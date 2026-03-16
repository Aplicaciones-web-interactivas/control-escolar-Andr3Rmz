@extends('layouts.app')
@section('content')

	@include('layouts.navbar')

	<div class="mx-auto w-full max-w-xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
		<h1 class="mb-4 text-3xl font-black">Editar horario</h1>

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

		<form action="{{ route('update.horario', $horario->id) }}" method="POST" class="space-y-4">
			@csrf
			@method('PUT')

			<div>
				<label for="materia_id" class="mb-1 block font-medium">Materia</label>
				<select id="materia_id" name="materia_id" class="w-full rounded-md border-2 border-gray-300 p-2" required>
					@foreach ($materias as $materia)
						<option value="{{ $materia->id }}" {{ old('materia_id', $horario->materia_id) == $materia->id ? 'selected' : '' }}>
							{{ $materia->nombre }} ({{ $materia->clave }})
						</option>
					@endforeach
				</select>
			</div>

			<div>
				<label for="user_id" class="mb-1 block font-medium">Docente</label>
				<select id="user_id" name="user_id" class="w-full rounded-md border-2 border-gray-300 p-2">
					<option value="">Sin docente asignado</option>
					@foreach ($usuarios as $usuario)
						<option value="{{ $usuario->id }}" {{ old('user_id', $horario->user_id) == $usuario->id ? 'selected' : '' }}>
							{{ $usuario->name }}
						</option>
					@endforeach
				</select>
			</div>

			<div>
				<label for="dia" class="mb-1 block font-medium">Dia</label>
				<select id="dia" name="dia" class="w-full rounded-md border-2 border-gray-300 p-2" required>
					@foreach (['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'] as $dia)
						<option value="{{ $dia }}" {{ old('dia', $horario->dia) == $dia ? 'selected' : '' }}>{{ $dia }}</option>
					@endforeach
				</select>
			</div>

			<div>
				<label for="hora_inicio" class="mb-1 block font-medium">Hora de inicio</label>
				<input type="time" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', substr($horario->hora_inicio, 0, 5)) }}"
					class="w-full rounded-md border-2 border-gray-300 p-2" required>
			</div>

			<div>
				<label for="hora_fin" class="mb-1 block font-medium">Hora de fin</label>
				<input type="time" id="hora_fin" name="hora_fin" value="{{ old('hora_fin', substr($horario->hora_fin, 0, 5)) }}"
					class="w-full rounded-md border-2 border-gray-300 p-2" required>
			</div>

			<div>
				<button type="submit" class="rounded-md bg-green-600 px-4 py-2 font-semibold text-white">
					Actualizar horario
				</button>
				<a href="{{ route('horarios') }}" class="ml-2 text-sm text-gray-600 hover:text-gray-800">Cancelar</a>
			</div>
		</form>
	</div>

@endsection