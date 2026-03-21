@extends('layouts.app')
@section('content')

@include('layouts.navbar')

<div class="mx-auto w-full max-w-xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-3xl font-black">Editar grupo</h1>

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

    <form action="{{ route('update.grupo', $grupo->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="horario_id" class="mb-1 block font-medium">Horario</label>
            <select id="horario_id" name="horario_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                @foreach ($horarios as $horario)
                    <option value="{{ $horario->id }}" {{ old('horario_id', $grupo->horario_id) == $horario->id ? 'selected' : '' }}>
                        {{ $horario->materia?->nombre ?? 'Sin materia' }} - {{ $horario->dia }}
                        {{ substr($horario->hora_inicio, 0, 5) }}-{{ substr($horario->hora_fin, 0, 5) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="user_id" class="mb-1 block font-medium">Docente</label>
            <select id="user_id" name="user_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
                <option value="">Selecciona un docente</option>
                @foreach ($docentes as $docente)
                    <option value="{{ $docente->id }}" {{ old('user_id', $grupo->user_id) == $docente->id ? 'selected' : '' }}>
                        {{ $docente->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <button type="submit" class="rounded-md bg-green-600 px-4 py-2 font-semibold text-white">
                Actualizar grupo
            </button>
            <a href="{{ route('grupos') }}" class="ml-2 text-sm text-gray-600 hover:text-gray-800">Cancelar</a>
        </div>
    </form>
</div>

@endsection
