<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materia;
use App\Models\horario as Horario;
use App\Models\grupo as Grupo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        return redirect()->route('login.vista')->with('success', 'Sesion cerrada.');
    }

    public function vistaMaterias()
    {
        $materias = Materia::all();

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
        $materiaEliminar = Materia::findOrFail($id);
        if ($materiaEliminar != null){
            $materiaEliminar->delete();
            return redirect()->back()->with('success', 'Materia eliminada correctamente.');
        }
        else 
            return redirect()->back()->with('error', 'Materia no encontrada.');
        return redirect()->back();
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
        $horarios = Horario::with(['materia', 'usuario'])->get();
        $materias = Materia::orderBy('nombre')->get();
        $usuarios = User::orderBy('name')->get();

        return view('admin.horarios', compact('horarios', 'materias', 'usuarios'));
    }

    public function saveHorarios(Request $request)
    {
        $request->merge([
            'user_id' => $request->input('user_id') ?: null,
        ]);

        $validated = $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'user_id' => 'nullable|exists:users,id',
            'dia' => 'required|string|in:Lunes,Martes,Miercoles,Jueves,Viernes',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        Horario::create($validated);

        return redirect()->route('horarios')->with('success', 'Horario guardado correctamente.');
    }

    public function deleteHorario($id)
    {
        $horario = Horario::findOrFail($id);
        $horario->delete();

        return redirect()->route('horarios')->with('success', 'Horario eliminado correctamente.');
    }

    public function registroHorario($id)
    {
        $horario = Horario::findOrFail($id);
        $materias = Materia::orderBy('nombre')->get();
        $usuarios = User::orderBy('name')->get();

        return view('admin.editarHorario', compact('horario', 'materias', 'usuarios'));
    }

    public function updateHorario(Request $request, $id)
    {
        $horario = Horario::findOrFail($id);

        $request->merge([
            'user_id' => $request->input('user_id') ?: null,
        ]);

        $validated = $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'user_id' => 'nullable|exists:users,id',
            'dia' => 'required|string|in:Lunes,Martes,Miercoles,Jueves,Viernes',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        $horario->update($validated);

        return redirect()->route('horarios')->with('success', 'Horario actualizado correctamente.');
    }

    public function vistaGrupos()
    {
        $horarios = Horario::with(['materia', 'usuario'])->orderBy('dia')->orderBy('hora_inicio')->get();
        $grupos = Grupo::with(['horario.materia', 'horario.usuario'])->latest()->get();

        return view('admin.grupos', compact('horarios', 'grupos'));
    }

    public function saveGrupos(Request $request)
    {
        $validated = $request->validate([
            'horario_id' => 'required|exists:horarios,id',
        ]);

        Grupo::create($validated);

        return redirect()->route('grupos')->with('success', 'Grupo creado correctamente.');
    }
}
