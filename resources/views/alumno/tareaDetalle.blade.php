@extends('layouts.app')
@section('content')

    @include('layouts.navbar')

    <div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-3xl font-black">{{ $tarea->nombre }}</h1>
                <p class="text-gray-700">Fecha limite: {{ $tarea->fecha_vencimiento->format('d/m/Y') }}</p>
            </div>
            <a href="{{ route('alumno.tareas') }}" class="rounded-md border border-gray-300 px-4 py-2 hover:bg-gray-100">Volver</a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-md border border-green-300 bg-green-50 px-3 py-2 text-green-800">
                {{ session('success') }}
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

        <div class="mb-6 rounded-md border border-gray-200 bg-gray-50 p-4">
            <p class="text-sm text-gray-700">{{ $tarea->descripcion }}</p>
        </div>

        <div class="mb-6 rounded-xl border border-gray-200 p-4">
            <h2 class="mb-3 text-lg font-semibold">Subir entrega (solo PDF)</h2>
            <form action="{{ route('alumno.tarea.entregar', $tarea->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="file" name="archivo" accept=".pdf,application/pdf" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                <button type="submit" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
                    Subir archivo
                </button>
            </form>
        </div>

        <h2 class="mb-3 text-lg font-semibold">Mis entregas</h2>
        <div class="overflow-x-auto table-shell">
            <table class="min-w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="border px-4 py-2 text-left">Archivo</th>
                        <th class="border px-4 py-2 text-left">Fecha de entrega</th>
                        <th class="border px-4 py-2 text-left">Estado</th>
                        <th class="border px-4 py-2 text-left">Comentarios</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entregas as $entrega)
                        <tr class="table-row">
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
                            <td class="border px-4 py-2 text-gray-700">{{ $entrega->comentarios ?: 'Sin comentarios' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border px-4 py-3 text-center text-gray-500">
                                Aun no has realizado entregas para esta tarea.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
