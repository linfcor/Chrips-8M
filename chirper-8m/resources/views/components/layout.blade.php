
<!DOCTYPE html>
<html lang="en" data-theme="lofi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - Chirps8M' : 'Chirps8M' }}</title>
    <link rel="preconnect" href="<https://fonts.bunny.net>">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-base-200 font-sans">
   <header class="bg-purple-600 text-white p-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">8M-Chirper</h1>
            
            <div class="flex items-center gap-4">
                @auth
                    <!-- Usuario autenticado -->
                    <span class="text-sm">{{ auth()->user()->name }}</span>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit">Cerrar Sesión</button>
                    </form>
                @else
                    <!-- Usuario invitado -->
                    <a href="/login">Iniciar Sesión</a>
                    <a href="/registro">Registrarse</a>
                @endauth
            </div>
        </div>
    </header>

    @if (session('success'))
    <div class="toast toast-top toast-center">
        <div class="alert alert-success animate-fade-out">
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <main class="flex-1 container mx-auto px-4 py-8">
       {{ $slot }}
    </main>

    <footer class="footer footer-center p-5 bg-base-300 text-base-content text-xs">
        <div>
            <p>© 2026 Chirps8M - Creado con Laravel por Laura Infantes Corrales</p>
        </div>
    </footer>
</body>

</html>