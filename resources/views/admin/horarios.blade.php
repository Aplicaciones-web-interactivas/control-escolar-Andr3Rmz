@extends('layouts.app')
@section('content')

@include('layouts.navbar')

    <div class="mx-auto w-full max-w-5xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-4 text-3xl font-black">Registro de horarios</h1>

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

        <form action="{{ route('horarios.guardar') }}" method="POST" class="mb-6 grid gap-4 md:grid-cols-2">
            @csrf
            <div>
                <label for="materia_id" class="mb-1 block font-medium">Materia</label>
                <select id="materia_id" name="materia_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                    <option value="">Selecciona una materia</option>
                    @foreach ($materias as $materia)
                        <option value="{{ $materia->id }}" {{ old('materia_id') == $materia->id ? 'selected' : '' }}>
                            {{ $materia->nombre }} ({{ $materia->clave }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <span class="mb-1 block font-medium">Dias</span>
                <div class="grid gap-2 sm:grid-cols-2 md:grid-cols-5">
                    @foreach (['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'] as $dia)
                        <label class="inline-flex items-center gap-2 rounded-md border border-gray-300 px-3 py-2">
                            <input
                                type="checkbox"
                                name="dias[]"
                                value="{{ $dia }}"
                                class="h-4 w-4"
                                {{ in_array($dia, old('dias', [])) ? 'checked' : '' }}
                            >
                            <span>{{ $dia }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="hora_inicio" class="mb-1 block font-medium">Hora de inicio</label>
                <input type="time" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio') }}"
                    class="w-full rounded-md border-2 border-gray-300 p-2" required>
            </div>

            <div>
                <label for="hora_fin" class="mb-1 block font-medium">Hora de fin</label>
                <input type="time" id="hora_fin" name="hora_fin" value="{{ old('hora_fin') }}"
                    class="w-full rounded-md border-2 border-gray-300 p-2" required>
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
                    Guardar horario
                </button>
            </div>
        </form>

        <div class="overflow-x-auto table-shell">
            <table class="min-w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="border px-4 py-2 text-left">Materia</th>
                        <th class="border px-4 py-2 text-left">Dia</th>
                        <th class="border px-4 py-2 text-left">Hora de inicio</th>
                        <th class="border px-4 py-2 text-left">Hora de fin</th>
                        <th class="border px-4 py-2 text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($horarios as $horario)
                        <tr class="table-row">
                            <td class="border px-4 py-2">{{ $horario->materia?->nombre ?? 'Sin materia' }}</td>
                            <td class="border px-4 py-2">{{ $horario->dia }}</td>
                            <td class="border px-4 py-2">{{ substr($horario->hora_inicio, 0, 5) }}</td>
                            <td class="border px-4 py-2">{{ substr($horario->hora_fin, 0, 5) }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('edit.horario', $horario->id) }}" class="text-blue-500 hover:text-blue-700">Editar</a>
                                <form action="{{ route('delete.horario', $horario->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-press text-red-500 hover:text-red-700">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border px-4 py-3 text-center text-gray-500">
                                No hay horarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $horarios->onEachSide(1)->links() }}
        </div>
    </div>


@endsection