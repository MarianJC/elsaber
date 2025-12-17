<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <div class="container">
        <!-- Lado izquierdo: imagen con overlay -->
        <div class="left">
            <div class="overlay">
                <img src="/images/logob.png" alt="Ancient Tomes Logo" class="logo">
                <h1>¡Bienvenido de nuevo!</h1>
                <p>Tu conocimiento te espera. ¡Adelante!</p>
            </div>
        </div>

        <!-- Lado derecho: formulario directamente -->
        <div class="right">
            <h2>Iniciar Sesión</h2>
            <p>Inicia sesión para comenzar la búsqueda de tu próximo gran <br> conocimiento.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email" required autocomplete="username">

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">

                <button type="submit"><b>Ingresar</b></button>

                <div class="register">
                    <p>¿No tienes una cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
                </div>
            </form>
        </div>
    </div>

</body>

</html>
