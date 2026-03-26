<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materia;
use App\Models\horario as Horario;
use App\Models\grupo as Grupo;
use App\Models\inscripcion as Inscripcion;
use App\Models\calificacion as Calificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function inicio()
    {
        return view('welcome');
    }

    public function guardar(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'clave_institucional' => 'required|string|max:255|unique:users,clave_institucional',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'nullable|in:user,admin',
        ]);

        User::create([
            'name' => $validated['name'],
            'clave_institucional' => $validated['clave_institucional'],
            'password' => $validated['password'],
            'rol' => $validated['rol'] ?? 'user',
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Usuario creado correctamente.');
    }

    public function vistaLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'clave_institucional' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt([
            'clave_institucional' => $credentials['clave_institucional'],
            'password' => $credentials['password'],
            'is_active' => true,
        ])) {
            $request->session()->regenerate();

            return redirect()->route('registro')->with('success', 'Inicio de sesion correcto.');
        }

        return back()
            ->withErrors(['clave_institucional' => 'Credenciales invalidas o usuario inactivo.'])
            ->onlyInput('clave_institucional');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesion cerrada.');
    }

    public function vistaMaterias()
    {
        $materias = Materia::orderBy('nombre')->paginate(5);

        return view('admin.materias', compact('materias'));
    }

    public function saveMaterias(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:255|unique:materias,clave',
        ]);

        $nuevaMateria = new Materia();
        $nuevaMateria->nombre = $validated['nombre'];
        $nuevaMateria->clave = $validated['codigo'];
        $nuevaMateria->save();

        return redirect()->back()->with('success', 'Materia guardada correctamente.');
    }

    public function deleteMateria($id)
    {
        try {
            $materiaEliminar = Materia::findOrFail($id);

            $materiaEliminar->deleteCascade();

            return redirect()->back()->with('success', 'Materia eliminada correctamente.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'No fue posible eliminar la materia.');
        }
    }

    public function registroMateria($id)
    {
        $materia = Materia::findOrFail($id);

        return view('admin.registroMateria', compact('materia'));
    }

    public function updateMateria(Request $request, $id)
    {
        $materia = Materia::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => [
                'required',
                'string',
                'max:255',
                Rule::unique('materias', 'clave')->ignore($materia->id),
            ],
        ]);

        $materia->nombre = $validated['nombre'];
        $materia->clave = $validated['codigo'];
        $materia->save();

        return redirect()->route('materias')->with('success', 'Materia editada correctamente.');
    }

    public function vistaHorarios()
    {
        $horarios = Horario::with('materia')->orderBy('dia')->orderBy('hora_inicio')->paginate(5);
        $materias = Materia::orderBy('nombre')->get();

        return view('admin.horarios', compact('horarios', 'materias'));
    }

    public function saveHorarios(Request $request)
    {
        $validated = $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'dias' => 'required|array|min:1',
            'dias.*' => 'required|string|in:Lunes,Martes,Miercoles,Jueves,Viernes',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        foreach ($validated['dias'] as $dia) {
            Horario::create([
                'materia_id' => $validated['materia_id'],
                'dia' => $dia,
                'hora_inicio' => $validated['hora_inicio'],
                'hora_fin' => $validated['hora_fin'],
            ]);
        }

        return redirect()->route('horarios')->with('success', 'Horarios guardados correctamente.');
    }

    public function deleteHorario($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $horario = Horario::findOrFail($id);
                $grupoIds = Grupo::where('horario_id', $horario->id)->pluck('id');

                if ($grupoIds->isNotEmpty()) {
                    \App\Models\calificacion::whereIn('grupo_id', $grupoIds)->delete();
                    \App\Models\inscripcion::whereIn('grupo_id', $grupoIds)->delete();
                    Grupo::whereIn('id', $grupoIds)->delete();
                }

                $horario->delete();
            });

            return redirect()->route('horarios')->with('success', 'Horario eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('horarios')->with('error', 'No fue posible eliminar el horario.');
        }
    }

    public function registroHorario($id)
    {
        $horario = Horario::findOrFail($id);
        $materias = Materia::orderBy('nombre')->get();

        return view('admin.editarHorario', compact('horario', 'materias'));
    }

    public function updateHorario(Request $request, $id)
    {
        $horario = Horario::findOrFail($id);

        $validated = $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'dia' => 'required|string|in:Lunes,Martes,Miercoles,Jueves,Viernes',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        $horario->update($validated);

        return redirect()->route('horarios')->with('success', 'Horario actualizado correctamente.');
    }

    public function vistaGrupos()
    {
        $horarios = Horario::with('materia')->orderBy('dia')->orderBy('hora_inicio')->get();
        $docentes = User::orderBy('name')->get();
        $grupos = Grupo::with(['horario.materia', 'usuario'])->withCount('inscripciones')->latest()->paginate(5);

        return view('admin.grupos', compact('horarios', 'docentes', 'grupos'));
    }

    public function saveGrupos(Request $request)
    {
        $validated = $request->validate([
            'horario_id' => 'required|exists:horarios,id',
            'user_id' => 'required|exists:users,id',
        ]);

        Grupo::create($validated);

        return redirect()->route('grupos')->with('success', 'Grupo creado correctamente.');
    }

    public function showGrupo($id)
    {
        $grupo = Grupo::with([
            'horario.materia',
            'usuario',
            'calificaciones',
        ])->findOrFail($id);

        $inscripciones = Inscripcion::with('usuario')
            ->where('grupo_id', $grupo->id)
            ->paginate(5);
        $calificaciones = $grupo->calificaciones->keyBy('usuario_id');

        return view('admin.grupoDetalle', compact('grupo', 'inscripciones', 'calificaciones'));
    }

    public function registroGrupo($id)
    {
        $grupo = Grupo::findOrFail($id);
        $horarios = Horario::with('materia')->orderBy('dia')->orderBy('hora_inicio')->get();
        $docentes = User::orderBy('name')->get();

        return view('admin.editarGrupo', compact('grupo', 'horarios', 'docentes'));
    }

    public function updateGrupo(Request $request, $id)
    {
        $grupo = Grupo::findOrFail($id);

        $validated = $request->validate([
            'horario_id' => 'required|exists:horarios,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $grupo->update($validated);

        return redirect()->route('grupos')->with('success', 'Grupo actualizado correctamente.');
    }

    public function deleteGrupo($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $grupo = Grupo::findOrFail($id);

                Calificacion::where('grupo_id', $grupo->id)->delete();
                Inscripcion::where('grupo_id', $grupo->id)->delete();
                $grupo->delete();
            });

            return redirect()->route('grupos')->with('success', 'Grupo eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('grupos')->with('error', 'No fue posible eliminar el grupo.');
        }
    }

    public function vistaInscripciones()
    {
        $grupos = Grupo::with(['horario.materia', 'usuario'])->latest()->get();
        $alumnos = User::where('rol', 'user')->orderBy('name')->get();
        $inscripciones = Inscripcion::with(['usuario', 'grupo.horario.materia', 'grupo.usuario'])->latest()->paginate(5);

        return view('admin.inscripciones', compact('grupos', 'alumnos', 'inscripciones'));
    }

    public function saveInscripcion(Request $request)
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'grupo_id' => [
                'required',
                'exists:grupos,id',
                Rule::unique('inscripcions')->where(function ($query) use ($request) {
                    return $query
                        ->where('usuario_id', $request->input('usuario_id'))
                        ->where('grupo_id', $request->input('grupo_id'));
                }),
            ],
        ]);

        Inscripcion::create($validated);

        return redirect()->route('inscripciones')->with('success', 'Inscripcion registrada correctamente.');
    }

    public function deleteInscripcion($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $inscripcion = Inscripcion::findOrFail($id);

                Calificacion::where('grupo_id', $inscripcion->grupo_id)
                    ->where('usuario_id', $inscripcion->usuario_id)
                    ->delete();

                $inscripcion->delete();
            });

            return redirect()->route('inscripciones')->with('success', 'Inscripcion eliminada correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('inscripciones')->with('error', 'No fue posible eliminar la inscripcion.');
        }
    }

    public function vistaCalificaciones(Request $request)
    {
        $grupos = Grupo::with(['horario.materia', 'usuario'])->latest()->get();
        $grupo = null;
        $inscripciones = collect();
        $calificaciones = collect();

        if ($request->filled('grupo_id')) {
            $grupo = Grupo::with(['horario.materia', 'usuario', 'calificaciones'])
                ->findOrFail($request->input('grupo_id'));
            $inscripciones = Inscripcion::with('usuario')
                ->where('grupo_id', $grupo->id)
                ->paginate(5)
                ->appends(['grupo_id' => $grupo->id]);
            $calificaciones = $grupo->calificaciones->keyBy('usuario_id');
        }

        return view('admin.calificaciones', compact('grupos', 'grupo', 'inscripciones', 'calificaciones'));
    }

    public function updateCalificacion(Request $request, $grupoId, $usuarioId)
    {
        $request->validate([
            'calificacion' => 'required|numeric|min:0|max:10',
        ]);

        $inscripcionExiste = Inscripcion::where('grupo_id', $grupoId)
            ->where('usuario_id', $usuarioId)
            ->exists();

        if (!$inscripcionExiste) {
            return redirect()->route('calificaciones', ['grupo_id' => $grupoId])
                ->with('error', 'No se puede calificar a un alumno no inscrito en el grupo.');
        }

        Calificacion::updateOrCreate(
            [
                'grupo_id' => $grupoId,
                'usuario_id' => $usuarioId,
            ],
            [
                'calificacion' => $request->input('calificacion'),
            ]
        );

        return redirect()->route('calificaciones', ['grupo_id' => $grupoId])
            ->with('success', 'Calificacion guardada correctamente.');
    }
}
