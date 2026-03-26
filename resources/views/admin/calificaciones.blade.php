@extends('layouts.app')
@section('content')

@include('layouts.navbar')

<div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-3xl font-black">Asignacion de calificaciones</h1>

    @if (session('success'))
        <div class="mb-4 rounded-md border border-green-300 bg-green-50 px-3 py-2 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-3 py-2 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-3 py-2 text-red-800">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('calificaciones') }}" method="GET" class="mb-6 grid gap-4 md:grid-cols-2">
        <div>
            <label for="grupo_id" class="mb-1 block font-medium">Grupo</label>
            <select id="grupo_id" name="grupo_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                <option value="">Selecciona un grupo</option>
                @foreach ($grupos as $item)
                    <option value="{{ $item->id }}" {{ (string) request('grupo_id') === (string) $item->id ? 'selected' : '' }}>
                        #{{ $item->id }} - {{ $item->horario?->materia?->nombre ?? 'Sin materia' }} -
                        {{ $item->horario?->dia ?? 'Sin dia' }}
                        @if ($item->horario)
                            {{ substr($item->horario->hora_inicio, 0, 5) }}-{{ substr($item->horario->hora_fin, 0, 5) }}
                        @endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <button type="submit" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
                Cargar alumnos del grupo
            </button>
        </div>
    </form>

    @if ($grupo)
        <div class="mb-4 rounded-md border border-gray-200 bg-gray-50 px-4 py-3 text-sm">
            <span class="font-semibold">Grupo #{{ $grupo->id }}</span>
            | Materia: {{ $grupo->horario?->materia?->nombre ?? 'Sin materia' }}
            | Docente: {{ $grupo->usuario?->name ?? 'Sin docente' }}
        </div>

        <div class="overflow-x-auto table-shell">
            <table class="min-w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="border px-4 py-2 text-left">Alumno</th>
                        <th class="border px-4 py-2 text-left">Clave institucional</th>
                        <th class="border px-4 py-2 text-left">Calificacion (0 a 10)</th>
                        <th class="border px-4 py-2 text-left">Accion</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inscripciones as $inscripcion)
                        <tr class="table-row">
                            <td class="border px-4 py-2">{{ $inscripcion->usuario?->name ?? 'Sin alumno' }}</td>
                            <td class="border px-4 py-2">{{ $inscripcion->usuario?->clave_institucional ?? '-' }}</td>
                            <td class="border px-4 py-2">
                                <form action="{{ route('update.calificacion', ['grupoId' => $grupo->id, 'usuarioId' => $inscripcion->usuario_id]) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input
                                        type="number"
                                        name="calificacion"
                                        step="0.1"
                                        min="0"
                                        max="10"
                                        value="{{ old('calificacion', $calificaciones[$inscripcion->usuario_id]->calificacion ?? '') }}"
                                        class="w-28 rounded-md border-2 border-gray-300 p-2"
                                        required
                                    >
                            </td>
                            <td class="border px-4 py-2">
                                    <button type="submit" class="btn-press rounded-md bg-green-600 px-3 py-1 font-semibold text-white shadow-sm">
                                        Guardar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border px-4 py-3 text-center text-gray-500">
                                El grupo seleccionado no tiene alumnos inscritos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $inscripciones->onEachSide(1)->links() }}
        </div>
    @endif
</div>

@endsection
