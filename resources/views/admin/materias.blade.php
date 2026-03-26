@extends('layouts.app')
@section('content')

    @include('layouts.navbar')

    <div class="mx-auto w-full max-w-4xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-4 text-3xl font-black">Registro de materias</h1>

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

        <div>
            <form action="{{ route('materias.guardar') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="nombre" class="mb-1 block font-medium">Nombre de la materia</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                        placeholder="Ejemplo: Algebra" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                </div>
                <div>
                    <label for="codigo" class="mb-1 block font-medium">Codigo de la materia</label>
                    <input type="text" id="codigo" name="codigo" value="{{ old('codigo') }}"
                        placeholder="Ejemplo: MAT101" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                </div>
                <button type="submit" class="btn-press rounded-md bg-green-600 px-4 py-2 font-semibold text-white shadow-sm">
                    Guardar materia
                </button>
            </form>

            <div class="mt-6 overflow-x-auto table-shell">
            <table class="min-w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="border px-4 py-2 text-left">Nombre</th>
                        <th class="border px-4 py-2 text-left">Codigo</th>
                        <th class="border px-4 py-2 text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materias as $materia)
                        <tr class="table-row">
                            <td class="border px-4 py-2">{{ $materia->nombre }}</td>
                            <td class="border px-4 py-2">{{ $materia->clave }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('edit.materia', $materia->id) }}"
                                    class="text-blue-500 hover:text-blue-700">Editar</a>
                                <form action="{{ route('delete.materia', $materia->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-press text-red-500 hover:text-red-700">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="border px-4 py-3 text-center text-gray-500">
                                No hay materias registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            <div class="mt-4">
                {{ $materias->onEachSide(1)->links() }}
            </div>
        </div>
    </div>

@endsection
