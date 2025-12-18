@extends('layouts.public')

@section('content')
    <div class="card  shadow-sm border-0 rounded-4 p-4">
        <div class="row g-4 ">
            {{-- Portada --}}
            <div class="col-md-4 d-flex justify-content-center">
                <div class="rounded-4 shadow-sm overflow-hidden" style="width: 100%; height: 480px; background: #f8f9fa;">

                    <img src="{{ $libro->portada
                        ? asset('storage/' . $libro->portada)
                        : 'https://ui-avatars.com/api/?name=' . urlencode($libro->titulo) }}"
                        alt="{{ $libro->titulo }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>

            {{-- Información del libro --}}
            <div class="col-md-8 ps-md-4"> <!-- ps-md-4 agrega padding-left en pantallas md+ -->
                <div class="card-body">
                    <h2 class="card-title fw-bold mb-3">{{ $libro->titulo }}</h2>

                    {{-- Autor --}}
                    <p class="mb-3 fw-semibold">{{ $libro->autor }}</p>

                    {{-- Categorías con badges --}}
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach ($libro->categorias as $categoria)
                            <span class="badge badge-categoria">
                                {{ $categoria->nombre }}
                            </span>
                        @endforeach
                    </div>

                    {{-- Sinopsis --}}
                    @if ($libro->sinopsis)
                        <h5 class="mt-3 mb-2">Sinopsis</h5>
                        <p class="text-secondary mb-4">{{ $libro->sinopsis }}</p>
                    @endif

                    {{-- Tarjetas Tipo y Ejemplares --}}
                    <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 rounded-4 p-3 text-center card-info-libro">
                                <h6 class="mb-1">Tipo</h6>
                                <p class="fw-bold mb-0">{{ ucfirst($libro->tipo) }}</p>
                            </div>

                        </div>
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 rounded-4 p-3 text-center card-info-libro">
                                <h6 class="mb-1">Ejemplares disponibles</h6>
                                <p class="fw-bold mb-0" id="ejemplaresDisponibles">{{ $ejemplaresDisponibles }}</p>
                            </div>

                        </div>
                    </div>

                    {{-- Botones de acción --}}
                    <div class="mt-3 d-flex gap-3 flex-wrap">
                        @php
                            $usuario = auth()->user();
                            $hayEjemplares = $libro->ejemplares->where('estado', 'disponible')->count() > 0;
                            $puedeSolicitar =
                                $hayEjemplares &&
                                (!$usuario->bloqueado_hasta || now()->gt($usuario->bloqueado_hasta)) &&
                                $usuario->prestamos()->where('estado', 'activo')->count() +
                                    $usuario->solicitudes()->where('estado', 'pendiente')->count() <
                                    ($usuario->hasRole('premium') ? 5 : 2);
                        @endphp

                        @if ($libro->tipo === 'fisico' && $puedeSolicitar)
                            <button class="btn btn-lg btn-libro">
                                <i class="fas fa-book-reader me-2"></i>Solicitar préstamo
                            </button>
                        @elseif($libro->tipo === 'fisico')
                            <button class="btn btn-secondary btn-lg" disabled>
                                @if (!$hayEjemplares)
                                    No hay ejemplares disponibles
                                @elseif($usuario->bloqueado_hasta && now()->lt($usuario->bloqueado_hasta))
                                    Usuario bloqueado temporalmente
                                @else
                                    Límite de préstamos alcanzado
                                @endif
                            </button>
                        @endif

                        @if ($libro->tipo === 'digital' && $libro->drive_file_id)
                            <a href="https://drive.google.com/file/d/{{ $libro->drive_file_id }}/preview" target="_blank"
                                class="btn btn-lg btn-libro">
                                <i class="fas fa-eye me-2"></i>Leer online
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
