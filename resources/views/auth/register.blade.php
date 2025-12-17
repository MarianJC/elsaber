<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>

    <div class="container">
        <!-- Lado izquierdo: formulario -->
        <div class="right left-form">
            <h2>Crear Cuenta</h2>
            <p>Regístrate para comenzar tu viaje hacia el conocimiento.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label for="name">Nombre completo:</label>
                <input type="text" id="name" name="name" required autocomplete="name"
                    value="{{ old('name') }}">

                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email" required autocomplete="username"
                    value="{{ old('email') }}">

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required autocomplete="new-password">

                <label for="password_confirmation">Confirmar Contraseña:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    autocomplete="new-password">

                <button type="submit"><b>Registrarse</b></button>

                <div class="register">
                    <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Iniciar Sesión</a></p>
                </div>
            </form>
        </div>

        <!-- Lado derecho: imagen con overlay -->
        <div class="left">
            <div class="overlay">
                <img src="/images/logob.png" alt="Logo" class="logo">
                <h1>¡Bienvenido a nuestra comunidad!</h1>
                <p>Explora y aprende sin límites.</p>
            </div>
        </div>
    </div>

</body>

</html>
