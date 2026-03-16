<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Login | {{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-black min-h-screen p-6 lg:p-8">
        @include('layouts.navbar')

        <div class="mx-auto w-full max-w-xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="mb-4 text-3xl font-black">Iniciar sesion</h1>

            @if (session('success'))
                <div class="mb-4 rounded-md border border-green-300 bg-green-50 px-3 py-2 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-md border border-red-300 bg-red-50 px-3 py-2 text-red-800">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.procesar') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="clave_institucional" class="mb-1 block font-medium">Clave institucional</label>
                    <input
                        type="text"
                        id="clave_institucional"
                        name="clave_institucional"
                        value="{{ old('clave_institucional') }}"
                        placeholder="Ejemplo: A12345"
                        class="w-full rounded-md border-2 border-gray-300 p-2"
                        required
                    >
                </div>

                <div>
                    <label for="password" class="mb-1 block font-medium">Contrasena</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contrasena"
                        class="w-full rounded-md border-2 border-gray-300 p-2"
                        required
                    >
                </div>

                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 font-semibold text-white">
                    Entrar
                </button>
            </form>
        </div>
    </body>
</html>
