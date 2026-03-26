@extends('layouts.app')
@section('content')

@include('layouts.navbar')

<div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-3xl font-black">Inscripciones de alumnos</h1>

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

    <form action="{{ route('inscripciones.guardar') }}" method="POST" class="mb-6 grid gap-4 md:grid-cols-2">
        @csrf

        <div>
            <label for="grupo_id" class="mb-1 block font-medium">Grupo</label>
            <select id="grupo_id" name="grupo_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                <option value="">Selecciona un grupo</option>
                @foreach ($grupos as $grupo)
                    <option value="{{ $grupo->id }}" {{ old('grupo_id') == $grupo->id ? 'selected' : '' }}>
                        #{{ $grupo->id }} - {{ $grupo->horario?->materia?->nombre ?? 'Sin materia' }} -
                        {{ $grupo->horario?->dia ?? 'Sin dia' }}
                        @if ($grupo->horario)
                            {{ substr($grupo->horario->hora_inicio, 0, 5) }}-{{ substr($grupo->horario->hora_fin, 0, 5) }}
                        @endif
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="usuario_id" class="mb-1 block font-medium">Alumno</label>
            <select id="usuario_id" name="usuario_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                <option value="">Selecciona un alumno</option>
                @foreach ($alumnos as $alumno)
                    <option value="{{ $alumno->id }}" {{ old('usuario_id') == $alumno->id ? 'selected' : '' }}>
                        {{ $alumno->name }} ({{ $alumno->clave_institucional }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <button type="submit" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
                Inscribir alumno
            </button>
        </div>
    </form>

    <div class="overflow-x-auto table-shell">
        <table class="min-w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="border px-4 py-2 text-left">Alumno</th>
                    <th class="border px-4 py-2 text-left">Grupo</th>
                    <th class="border px-4 py-2 text-left">Materia</th>
                    <th class="border px-4 py-2 text-left">Docente</th>
                    <th class="border px-4 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inscripciones as $inscripcion)
                    <tr class="table-row">
                        <td class="border px-4 py-2">{{ $inscripcion->usuario?->name ?? 'Sin alumno' }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('grupos.show', $inscripcion->grupo_id) }}" class="text-blue-500 hover:text-blue-700">
                                #{{ $inscripcion->grupo_id }}
                            </a>
                        </td>
                        <td class="border px-4 py-2">{{ $inscripcion->grupo?->horario?->materia?->nombre ?? 'Sin materia' }}</td>
                        <td class="border px-4 py-2">{{ $inscripcion->grupo?->usuario?->name ?? 'Sin docente' }}</td>
                        <td class="border px-4 py-2">
                            <form action="{{ route('delete.inscripcion', $inscripcion->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-press text-red-500 hover:text-red-700">Desinscribir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="border px-4 py-3 text-center text-gray-500">
                            Aun no hay inscripciones registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $inscripciones->onEachSide(1)->links() }}
    </div>
</div>

@endsection
