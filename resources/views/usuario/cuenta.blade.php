@extends('layouts.public')

@section('content')
<div class="row">
    {{-- Sidebar --}}
    <div class="col-md-3 d-flex">
        @include('usuario.sidebar')
    </div>

    {{-- Contenido principal --}}
    <div class="col-md-9">
        <h3 class="mb-4">Mi cuenta</h3>

        {{-- Card de perfil --}}
        <div class="card shadow-sm rounded-4 mb-4 p-4 border-0">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-user-circle fa-3x text-primary me-3"></i>
                <div>
                    <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                    <p class="text-muted mb-0">{{ ucfirst(auth()->user()->getRoleNames()->first()) }}</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6 mb-2">
                    <p class="mb-1 text-muted">Email</p>
                    <p class="fw-semibold">{{ auth()->user()->email }}</p>
                </div>
                <div class="col-md-6 mb-2">
                    <p class="mb-1 text-muted">Préstamos activos</p>
                    <p class="fw-semibold">{{ auth()->user()->prestamos()->where('estado', 'activo')->count() }}</p>
                </div>
                <div class="col-md-6 mb-2">
                    <p class="mb-1 text-muted">Reservas pendientes</p>
                    <p class="fw-semibold">{{ auth()->user()->solicitudes()->where('estado','pendiente')->count() }}</p>
                </div>
            </div>
        </div>

        {{-- Botones de acción --}}
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('usuario.prestamos') }}" class="btn btn-primary shadow-sm rounded-4">
                <i class="fas fa-book-reader me-2"></i> Ver mis préstamos
            </a>
            <a href="{{ route('usuario.reservas') }}" class="btn btn-warning shadow-sm rounded-4 text-dark">
                <i class="fas fa-clock me-2"></i> Ver mis reservas
            </a>
        </div>
    </div>
</div>

@push('css')
<style>
    .list-group-item.active {
        background: linear-gradient(90deg, #67abbf, #afd7de);
        color: #04142c;
        font-weight: 600;
        border-radius: 0.5rem;
    }

    .card {
        background-color: #fff;
    }

    .fw-semibold {
        font-weight: 600;
    }
</style>
@endpush
@endsection
