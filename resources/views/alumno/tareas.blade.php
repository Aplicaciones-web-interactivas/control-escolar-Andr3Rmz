@extends('layouts.app')
@section('content')

    @include('layouts.navbar')

    <div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-1 text-3xl font-black">Mis tareas</h1>
        <p class="mb-4 text-gray-700">Consulta tus tareas y sube tus archivos PDF.</p>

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

        <div class="overflow-x-auto table-shell">
            <table class="min-w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="border px-4 py-2 text-left">Tarea</th>
                        <th class="border px-4 py-2 text-left">Grupo</th>
                        <th class="border px-4 py-2 text-left">Vence</th>
                        <th class="border px-4 py-2 text-left">Estado</th>
                        <th class="border px-4 py-2 text-left">Accion</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tareas as $tarea)
                        <tr class="table-row">
                            <td class="border px-4 py-2">
                                <p class="font-semibold">{{ $tarea->nombre }}</p>
                                <p class="text-xs text-gray-600">{{ \Illuminate\Support\Str::limit($tarea->descripcion, 80) }}</p>
                            </td>
                            <td class="border px-4 py-2">{{ optional(optional(optional($tarea->grupo)->horario)->materia)->nombre ?? 'Sin materia' }}</td>
                            <td class="border px-4 py-2">{{ $tarea->fecha_vencimiento->format('d/m/Y') }}</td>
                            <td class="border px-4 py-2">
                                @if ($tarea->mis_entregas_count > 0)
                                    <span class="rounded-md bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Entregada</span>
                                @elseif ($tarea->fecha_vencimiento->isBefore(today()))
                                    <span class="rounded-md bg-red-100 px-2 py-1 text-xs font-semibold text-red-800">Vencida</span>
                                @else
                                    <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800">Pendiente</span>
                                @endif
                            </td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('alumno.tarea.detalle', $tarea->id) }}" class="text-blue-600 hover:text-blue-800">
                                    Ver detalle
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border px-4 py-3 text-center text-gray-500">
                                No tienes tareas asignadas.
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
