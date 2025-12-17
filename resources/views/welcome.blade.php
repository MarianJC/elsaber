<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca "EL SABER""</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased">
    <div class="relative min-h-screen bg-cover bg-center" style="background-image: url('/images/fondow.png');">

        <!-- Logo en esquina superior izquierda -->
        <div class="absolute top-4 left-4">
            <img src="/images/logob.png" alt="Ancient Tomes Logo" class="h-20 w-auto">
        </div>

        <div class="flex flex-col items-center justify-center min-h-screen bg-black bg-opacity-40">
            <!-- Main Title -->
            <h1 class="text-5xl font-bold text-white text-center mb-4">
                BIBLIOTECA "PEDRO P. DIAZ""
            </h1>
            <h2 class="text-xl text-white text-center mb-8">
                Todo el universo de la lectura, al alcance de tu mano digital.
            </h2>

            <!-- Buttons -->
            <div class="flex gap-6">
                @if (Route::has('login'))
                    @guest
                        <a href="{{ route('login') }}"
                            class="w-56 py-3 text-center bg-white font-semibold rounded-full 
                hover:opacity-90 hover:scale-105 transform transition duration-300 text-black">
                            Iniciar Sesión
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="w-56 text-center py-3 text-white font-semibold rounded-full 
                    hover:opacity-90 hover:scale-105 transform transition duration-300"
                                style="background-color: #000016;">
                                Registrarse
                            </a>
                        @endif
                    @endguest
                @endif
            </div>
        </div>
    </div>
</body>
</html>
