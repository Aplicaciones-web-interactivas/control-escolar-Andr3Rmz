@extends('layouts.app')
@section('content')

    @include('layouts.navbar')

    <div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-3xl font-black">Entregas</h1>
                <p class="text-gray-700">Tarea: {{ $tarea->nombre }}</p>
            </div>
            <a href="{{ route('tareas') }}" class="rounded-md border border-gray-300 px-4 py-2 hover:bg-gray-100">Volver</a>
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

        <div class="overflow-x-auto table-shell">
            <table class="min-w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="border px-4 py-2 text-left">Alumno</th>
                        <th class="border px-4 py-2 text-left">Archivo</th>
                        <th class="border px-4 py-2 text-left">Fecha</th>
                        <th class="border px-4 py-2 text-left">Estado</th>
                        <th class="border px-4 py-2 text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entregas as $entrega)
                        <tr class="table-row align-top">
                            <td class="border px-4 py-2">{{ $entrega->alumno->name ?? 'Alumno' }}</td>
                            <td class="border px-4 py-2">
                                <p>{{ $entrega->nombre_original }}</p>
                                <div class="mt-1 flex gap-3 text-xs">
                                    <a href="{{ route('entregas.ver', $entrega->id) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                        Ver PDF
                                    </a>
                                </div>
                            </td>
                            <td class="border px-4 py-2">{{ $entrega->created_at->format('d/m/Y H:i') }}</td>
                            <td class="border px-4 py-2">
                                @if ($entrega->revisada)
                                    <span class="rounded-md bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Revisada</span>
                                @else
                                    <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800">Pendiente</span>
                                @endif
                            </td>
                            <td class="border px-4 py-2">
                                @if (!$entrega->revisada)
                                    <form action="{{ route('entregas.revisar', $entrega->id) }}" method="POST" class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <textarea name="comentarios" rows="2" placeholder="Comentario opcional" class="w-full rounded-md border-2 border-gray-300 p-2"></textarea>
                                        <button type="submit" class="btn-press rounded-md bg-green-600 px-3 py-1 text-white">Marcar revisada</button>
                                    </form>
                                @else
                                    <p class="text-xs text-gray-700">{{ $entrega->comentarios ?: 'Sin comentarios' }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border px-4 py-3 text-center text-gray-500">
                                Aun no hay entregas para esta tarea.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $entregas->onEachSide(1)->links() }}
        </div>
    </div>

@endsection
