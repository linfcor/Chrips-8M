<x-layout>
    <x-slot:title>
        Iniciar Sesión
    </x-slot:title>

    <div class="min-h-[calc(100vh-16rem)] flex items-center justify-center px-4">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg border border-gray-200">
            <div class="p-8">
                <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">
                    Iniciar Sesión
                </h1>

                <form method="POST" action="/login" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-purple-600 focus:border-purple-600"
                        >
                        @error('email')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contraseña --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Contraseña
                        </label>
                        <input
                            type="password"
                            name="password"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-purple-600 focus:border-purple-600"
                        >
                        @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Botón --}}
                    <button
                        type="submit"
                        class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2.5 rounded-lg shadow transition"
                    >
                        Entrar
                    </button>

                    {{-- Enlace a registro --}}
                    <p class="text-center text-sm text-gray-600 mt-4">
                        ¿No tienes cuenta?
                        <a href="/registro" class="text-purple-600 hover:underline font-medium">
                            Crear una cuenta
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-layout>
