<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca del IESTP “Pedro P. Díaz”</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Toastr --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    {{-- FontAwesome para íconos --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Custom CSS --}}
    <style>
        :root {
            --c-1: #04142c;
            /* Base oscura */
            --c-2: #041c34;
            /* Base secundaria */
            --c-accent-1: #67abbf;
            /* Acento claro 1 */
            --c-accent-2: #afd7de;
            /* Acento claro 2 */
            --c-accent-3: #eff7f7;
            /* Fondo panel */
            --bg-panel: #eff7f7;
        }

        body {
            background-color: var(--bg-panel);
            font-family: 'Segoe UI', sans-serif;
            margin-bottom: 60px;
            /* espacio para footer fijo */
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, var(--c-1), var(--c-2));
        }

        .navbar .navbar-brand,
        .navbar .nav-link,
        .navbar .dropdown-toggle {
            color: #fff !important;
            font-weight: 600;
        }

        .navbar .nav-link:hover,
        .navbar .dropdown-item:hover {
            color: var(--c-accent-1) !important;
        }

        /* Buscador navbar */
        .navbar .form-control {
            border-radius: 0.5rem 0 0 0.5rem;
            padding: 0.35rem 0.75rem;
            width: 300px;
            /* más ancho */
        }

        .navbar .btn-search {
            border-radius: 0 0.5rem 0.5rem 0;
            background: var(--c-accent-1);
            color: var(--c-1);
            border: none;
            transition: all 0.3s ease;
        }

        .navbar .btn-search:hover {
            background: var(--c-accent-2);
            color: var(--c-1);
        }

        /* Cards */
        .card {
            border-radius: 0.9rem;
            border: none;
            background-color: #fff;
            box-shadow: 0 8px 20px rgba(4, 20, 44, 0.08);
        }

        /* Footer fijo */
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: var(--c-2);
            color: #fff;
            text-align: center;
            padding: 10px 0;
            z-index: 999;
        }

        /* Botones primarios */
        .btn-primary {
            background: linear-gradient(90deg, var(--c-accent-1), var(--c-accent-2));
            border: none;
            color: var(--c-1);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, var(--c-1), var(--c-2));
            color: #fff;
        }

        /* Logo navbar */
        .navbar-brand img {
            height: 35px;
            margin-right: 8px;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            {{-- Logo y marca --}}
            <a class="navbar-brand d-flex align-items-center" href="{{ route('usuario.catalogo') }}">
                <img src="{{ asset('images/logob.png') }}" alt="Logo"> <!-- Cambia la ruta por tu logo -->
                Biblioteca “Pedro P. Díaz”
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                {{-- Menú --}}
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('usuario.catalogo') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('usuario.catalogoFiltrado') }}">Categorías</a></li>
                </ul>

                {{-- Buscador --}}
                <form class="d-flex me-3" method="GET" action="{{ route('usuario.catalogoFiltrado') }}">
                    <input class="form-control" type="search" placeholder="Buscar libros..." name="search"
                        value="{{ request('search') }}">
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
    <div class="container my-4">
        @yield('content')
    </div>

    {{-- Footer fijo --}}
    <footer>
        <strong>Biblioteca del IESTP “Pedro P. Díaz”</strong>
    </footer>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    @stack('scripts')
</body>

</html>
