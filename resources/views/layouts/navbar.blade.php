<nav class="mx-auto mb-6 flex w-full max-w-5xl flex-wrap items-start justify-between gap-3 rounded-lg border border-gray-200 bg-white px-4 py-3 shadow-sm md:items-center">
    <span class="text-lg font-bold">Control Escolar</span>
    <div class="flex flex-wrap items-center gap-3 text-sm md:gap-4">
        <a href="{{ route('registro') }}"
            class="{{ request()->routeIs('registro') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Registro
        </a>
        <a href="{{ route('materias') }}"
            class="{{ request()->routeIs('materias') || request()->routeIs('edit.materia') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Materias
        </a>
        <a href="{{ route('horarios') }}"
            class="{{ request()->routeIs('horarios') || request()->routeIs('edit.horario') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Horarios
        </a>
        <a href="{{ route('grupos') }}"
            class="{{ request()->routeIs('grupos') || request()->routeIs('edit.grupo') || request()->routeIs('grupos.show') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Grupos
        </a>
        <a href="{{ route('inscripciones') }}"
            class="{{ request()->routeIs('inscripciones') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Inscripciones
        </a>
        <a href="{{ route('calificaciones') }}"
            class="{{ request()->routeIs('calificaciones') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Calificaciones
        </a>
        <a href="{{ route('tareas') }}"
            class="{{ request()->routeIs('tareas') || request()->routeIs('tareas.*') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Tareas
        </a>
        <a href="{{ route('alumno.tareas') }}"
            class="{{ request()->routeIs('alumno.tareas') || request()->routeIs('alumno.tarea.*') ? 'rounded-md bg-green-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Mis tareas
        </a>
        @guest
        <a href="{{ route('login') }}"
            class="{{ request()->routeIs('login') ? 'rounded-md bg-blue-600 px-3 py-1 text-white' : 'rounded-md border border-gray-300 px-3 py-1 hover:bg-gray-100' }}">
            Login
        </a>
        @endguest
        @auth
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="rounded-md border border-red-300 px-3 py-1 text-red-600 hover:bg-red-50">
                    Cerrar sesion
                </button>
            </form>
        @endauth
    </div>
</nav>