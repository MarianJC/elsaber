<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca "El Saber"</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Toastr --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    {{-- FontAwesome para íconos --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/user-custom.css') }}">

</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            {{-- Logo y marca --}}
            <a class="navbar-brand d-flex align-items-center" href="{{ route('usuario.catalogo') }}">
                <img src="{{ asset('images/logob.png') }}" alt="Logo"> <!-- Cambia la ruta por tu logo -->
                EL SABER
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                {{-- Menú --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('usuario.catalogo') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="{{ route('usuario.catalogoFiltrado') }}">Categorías</a></li>
                </ul>

                {{-- Buscador --}}
                <form class="d-flex me-3" method="GET" action="{{ route('usuario.catalogoFiltrado') }}">
                    <input class="form-control" type="search" name="search" value="{{ request('search') }}">
                    <button class="btn btn-search" type="submit"><i class="fas fa-search"></i></button>
                </form>


                {{-- Auth --}}
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                                href="#">{{ auth()->user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('usuario.cuenta') }}">Mi cuenta</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item">Cerrar sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                    @guest
                        <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Ingresar</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Contenido --}}
    <div class="container-fluid my-4 px-5">
        @yield('content')
    </div>

    {{-- Footer rediseñado y dinámico --}}
    <footer style="background-color: #02162d; color: #fff; padding: 40px 0; font-size: 14px;">
        <div class="container">
            <div class="row">
                {{-- Nombre y derechos --}}
                <div class="col-md-3 mb-3">
                    <h5>Biblioteca "El Saber"</h5>
                    <p>&copy; {{ date('Y') }} Todos los derechos reservados <i class="fas fa-copyright"></i></p>
                </div>

                {{-- Contacto --}}
                <div class="col-md-3 mb-3">
                    <h5>Contáctanos</h5>
                    <p><i class="fas fa-phone"></i> +51 987 654 321</p>
                    <p><i class="fas fa-envelope"></i> contacto@elsaber.com</p>
                </div>

                {{-- Ubicación --}}
                <div class="col-md-3 mb-3">
                    <h5>Ubicación</h5>
                    <p><i class="fas fa-map-marker-alt"></i> Av. Principal 123, Lima, Perú</p>
                </div>

                {{-- Horario --}}
                <div class="col-md-3 mb-3">
                    <h5>Horario de atención</h5>
                    <p><i class="fas fa-clock"></i> Lunes a Viernes: 9:00 - 18:00</p>
                    <p><i class="fas fa-clock"></i> Sábados: 10:00 - 14:00</p>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.2)">

            <div class="text-center">
                Hecho con ❤️ por Biblioteca "El Saber"
            </div>
        </div>
    </footer>



    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    @if (session('toast_success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "timeOut": "4000"
                };
                toastr.success("{{ session('toast_success') }}");
            });
        </script>
    @endif
    @stack('scripts')
</body>

</html>
