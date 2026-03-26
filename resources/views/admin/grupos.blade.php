@extends('layouts.app')
@section('content')

@include('layouts.navbar')

<div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-3xl font-black">Registro de grupos</h1>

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

    <form action="{{ route('grupos.guardar') }}" method="POST" class="mb-6 grid gap-4 md:grid-cols-2">
        @csrf

        <div>
            <label for="horario_id" class="mb-1 block font-medium">Horario</label>
            <select id="horario_id" name="horario_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                <option value="">Selecciona un horario</option>
                @foreach ($horarios as $horario)
                    <option value="{{ $horario->id }}" {{ old('horario_id') == $horario->id ? 'selected' : '' }}>
                        {{ $horario->materia?->nombre ?? 'Sin materia' }} - {{ $horario->dia }} {{ substr($horario->hora_inicio, 0, 5) }}-{{ substr($horario->hora_fin, 0, 5) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="user_id" class="mb-1 block font-medium">Docente</label>
            <select id="user_id" name="user_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                <option value="">Selecciona un docente</option>
                @foreach ($docentes as $docente)
                    <option value="{{ $docente->id }}" {{ old('user_id') == $docente->id ? 'selected' : '' }}>
                        {{ $docente->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <button type="submit" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
                Crear grupo
            </button>
        </div>
    </form>

    <div class="overflow-x-auto table-shell">
        <table class="min-w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="border px-4 py-2 text-left">ID Grupo</th>
                    <th class="border px-4 py-2 text-left">Materia</th>
                    <th class="border px-4 py-2 text-left">Docente</th>
                    <th class="border px-4 py-2 text-left">Dia</th>
                    <th class="border px-4 py-2 text-left">Horario</th>
                    <th class="border px-4 py-2 text-left">Inscritos</th>
                    <th class="border px-4 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($grupos as $grupo)
                    <tr class="table-row">
                        <td class="border px-4 py-2">
                            <a href="{{ route('grupos.show', $grupo->id) }}" class="text-blue-500 hover:text-blue-700">
                                #{{ $grupo->id }}
                            </a>
                        </td>
                        <td class="border px-4 py-2">{{ $grupo->horario?->materia?->nombre ?? 'Sin materia' }}</td>
                        <td class="border px-4 py-2">{{ $grupo->usuario?->name ?? 'Sin docente' }}</td>
                        <td class="border px-4 py-2">{{ $grupo->horario?->dia ?? 'Sin dia' }}</td>
                        <td class="border px-4 py-2">
                            @if ($grupo->horario)
                                {{ substr($grupo->horario->hora_inicio, 0, 5) }} - {{ substr($grupo->horario->hora_fin, 0, 5) }}
                            @else
                                Sin horario
                            @endif
                        </td>
                        <td class="border px-4 py-2">{{ $grupo->inscripciones_count }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('grupos.show', $grupo->id) }}" class="text-blue-500 hover:text-blue-700">Ver alumnos</a>
                            <a href="{{ route('edit.grupo', $grupo->id) }}" class="ml-2 text-blue-500 hover:text-blue-700">Editar</a>
                            <form action="{{ route('delete.grupo', $grupo->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-press ml-2 text-red-500 hover:text-red-700">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border px-4 py-3 text-center text-gray-500">
                            Aun no hay grupos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $grupos->onEachSide(1)->links() }}
    </div>
</div>

@endsection
