@extends('layouts.app')
@section('content')

    @include('layouts.navbar')

    <div class="mx-auto w-full max-w-4xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-4 text-3xl font-black">{{ $tarea ? 'Editar tarea' : 'Nueva tarea' }}</h1>

        @if (isset($errors) && $errors->any())
            <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-3 py-2 text-red-800">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $tarea ? route('tareas.actualizar', $tarea->id) : route('tareas.guardar') }}" method="POST" class="space-y-4">
            @csrf
            @if ($tarea)
                @method('PUT')
            @endif

            <div>
                <label for="nombre" class="mb-1 block font-medium">Nombre de la tarea</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $tarea->nombre ?? '') }}"
                    class="w-full rounded-md border-2 border-gray-300 p-2" required>
            </div>

            <div>
                <label for="descripcion" class="mb-1 block font-medium">Descripcion</label>
                <textarea id="descripcion" name="descripcion" rows="5" class="w-full rounded-md border-2 border-gray-300 p-2" required>{{ old('descripcion', $tarea->descripcion ?? '') }}</textarea>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="grupo_id" class="mb-1 block font-medium">Grupo</label>
                    <select id="grupo_id" name="grupo_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                        <option value="">Selecciona un grupo</option>
                        @foreach ($grupos as $grupo)
                            <option value="{{ $grupo->id }}" @selected(old('grupo_id', $tarea->grupo_id ?? '') == $grupo->id)>
                                Grupo #{{ $grupo->id }} - {{ optional(optional($grupo->horario)->materia)->nombre ?? 'Sin materia' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="fecha_vencimiento" class="mb-1 block font-medium">Fecha de vencimiento</label>
                    <input type="date" id="fecha_vencimiento" name="fecha_vencimiento"
                        value="{{ old('fecha_vencimiento', isset($tarea) ? $tarea->fecha_vencimiento->format('Y-m-d') : '') }}"
                        min="{{ now()->toDateString() }}"
                        class="w-full rounded-md border-2 border-gray-300 p-2" required>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
                    {{ $tarea ? 'Actualizar tarea' : 'Guardar tarea' }}
                </button>
                <a href="{{ route('tareas') }}" class="rounded-md border border-gray-300 px-4 py-2 hover:bg-gray-100">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

@endsection
