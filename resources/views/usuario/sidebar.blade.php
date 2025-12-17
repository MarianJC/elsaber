<div class="card shadow-sm rounded-4 mb-0">
    <div class="card-body p-3">
        <h5 class="card-title mb-3">Panel de navegación</h5>
        <div class="list-group list-group-flush">
            <a href="{{ route('usuario.cuenta') }}" class="list-group-item list-group-item-action {{ request()->routeIs('usuario.cuenta') ? 'active' : '' }}">
                <i class="fas fa-user me-2"></i> Mi Cuenta
            </a>
            <a href="{{ route('usuario.prestamos') }}" class="list-group-item list-group-item-action {{ request()->routeIs('usuario.prestamos') ? 'active' : '' }}">
                <i class="fas fa-book-reader me-2"></i> Mis Préstamos
            </a>
            <a href="{{ route('usuario.reservas') }}" class="list-group-item list-group-item-action {{ request()->routeIs('usuario.reservas') ? 'active' : '' }}">
                <i class="fas fa-clock me-2"></i> Mis Reservas
            </a>
        </div>
    </div>
</div>
