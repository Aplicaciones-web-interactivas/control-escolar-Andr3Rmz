@extends('layouts.app')
@section('content')

@include('layouts.navbar')

<div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-black">Tareas</h1>
            <p class="text-gray-700">Aqui puedes gestionar las tareas asignadas a tus grupos.</p>
        </div>
        <a href="{{ route('tareas.crear') }}" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
            Nueva tarea
        </a>
    </div>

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

    <form method="GET" action="{{ route('tareas') }}" class="mb-4 grid gap-3 md:grid-cols-[1fr_auto]">
        <select name="grupo_id" class="w-full rounded-md border-2 border-gray-300 p-2">
            <option value="">Todos los grupos</option>
            @foreach ($grupos as $grupo)
                <option value="{{ $grupo->id }}" @selected(request('grupo_id') == $grupo->id)>
                    Grupo #{{ $grupo->id }} - {{ optional(optional($grupo->horario)->materia)->nombre ?? 'Sin materia' }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn-press rounded-md border border-gray-300 px-4 py-2 hover:bg-gray-100">
            Filtrar
        </button>
    </form>

    <div class="overflow-x-auto table-shell">
        <table class="min-w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="border px-4 py-2 text-left">Tarea</th>
                    <th class="border px-4 py-2 text-left">Grupo</th>
                    <th class="border px-4 py-2 text-left">Vence</th>
                    <th class="border px-4 py-2 text-left">Entregas</th>
                    <th class="border px-4 py-2 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tareas as $tarea)
                    <tr class="table-row">
                        <td class="border px-4 py-2">
                            <p class="font-semibold">{{ $tarea->nombre }}</p>
                            <p class="text-xs text-gray-600">{{ \Illuminate\Support\Str::limit($tarea->descripcion, 80) }}</p>
                        </td>
                        <td class="border px-4 py-2">
                            {{ optional(optional(optional($tarea->grupo)->horario)->materia)->nombre ?? 'Sin materia' }}
                        </td>
                        <td class="border px-4 py-2">{{ $tarea->fecha_vencimiento->format('d/m/Y') }}</td>
                        <td class="border px-4 py-2">{{ $tarea->entregas_count }}</td>
                        <td class="border px-4 py-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('tareas.entregas', $tarea->id) }}" class="text-blue-600 hover:text-blue-800">
                                    Ver entregas
                                </a>
                                <a href="{{ route('tareas.editar', $tarea->id) }}" class="text-blue-600 hover:text-blue-800">
                                    Editar
                                </a>
                                <form action="{{ route('tareas.eliminar', $tarea->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-press text-red-600 hover:text-red-800">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="border px-4 py-3 text-center text-gray-500">
                            No hay tareas registradas para tus grupos.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $tareas->onEachSide(1)->links() }}
    </div>
</div>

@endsection