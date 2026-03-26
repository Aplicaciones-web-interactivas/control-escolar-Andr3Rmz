@extends('layouts.app')
@section('content')

@include('layouts.navbar')

<div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-3xl font-black">Grupo #{{ $grupo->id }}</h1>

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

    <div class="mb-6 grid gap-2 rounded-md border border-gray-200 bg-gray-50 p-4 text-sm md:grid-cols-2">
        <p><span class="font-semibold">Materia:</span> {{ $grupo->horario?->materia?->nombre ?? 'Sin materia' }}</p>
        <p><span class="font-semibold">Docente:</span> {{ $grupo->usuario?->name ?? 'Sin docente' }}</p>
        <p><span class="font-semibold">Dia:</span> {{ $grupo->horario?->dia ?? 'Sin dia' }}</p>
        <p>
            <span class="font-semibold">Horario:</span>
            @if ($grupo->horario)
                {{ substr($grupo->horario->hora_inicio, 0, 5) }} - {{ substr($grupo->horario->hora_fin, 0, 5) }}
            @else
                Sin horario
            @endif
        </p>
    </div>

    <div class="mb-4">
        <a href="{{ route('inscripciones') }}" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
            Administrar inscripciones
        </a>
        <a href="{{ route('calificaciones', ['grupo_id' => $grupo->id]) }}" class="btn-press ml-2 rounded-md border border-gray-300 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-100">
            Asignar calificaciones
        </a>
    </div>

    <div class="overflow-x-auto table-shell">
        <table class="min-w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="border px-4 py-2 text-left">Alumno</th>
                    <th class="border px-4 py-2 text-left">Clave institucional</th>
                    <th class="border px-4 py-2 text-left">Calificacion</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inscripciones as $inscripcion)
                    <tr class="table-row">
                        <td class="border px-4 py-2">{{ $inscripcion->usuario?->name ?? 'Sin alumno' }}</td>
                        <td class="border px-4 py-2">{{ $inscripcion->usuario?->clave_institucional ?? '-' }}</td>
                        <td class="border px-4 py-2">
                            {{ $calificaciones[$inscripcion->usuario_id]->calificacion ?? 'Sin calificar' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="border px-4 py-3 text-center text-gray-500">
                            Este grupo aun no tiene alumnos inscritos.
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
