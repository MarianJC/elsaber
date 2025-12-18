@extends('layouts.public')

@section('content')

{{-- Banner principal --}}
<div id="bannerCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner rounded-4 shadow-sm">
        <div class="carousel-item active">
            <img src="{{ asset('images/banner1.png') }}" class="d-block w-100" alt="Banner 1" style="height:400px; object-fit:cover;">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/banner2.jfif') }}" class="d-block w-100" alt="Banner 2" style="height:400px; object-fit:cover;">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/banner3.jfif') }}" class="d-block w-100" alt="Banner 3" style="height:400px; object-fit:cover;">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
    </button>
</div>

{{-- Últimos añadidos --}}
<div class="mb-5">
    <h3 class="mb-3">Últimos añadidos</h3>
    <div class="row g-3">
        @foreach($ultimos as $libro)
        <div class="col-6 col-md-3 col-lg-2">
            <div class="card h-100 catalogo-card">
                <img src="{{ $libro->portada ? asset('storage/' . $libro->portada) : 'https://ui-avatars.com/api/?name=' . $libro->titulo }}"
                     class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title">{{ $libro->titulo }}</h6>
                    <p class="card-text text-muted">{{ $libro->autor }}</p>
                    <a href="{{ route('usuario.libro.detalle', $libro) }}" class="btn btn-primary mt-auto btn-sm">Ver</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Libros por categorías --}}
@foreach($categorias as $categoria)
<div class="mb-5">
    <h3 class="mb-3">{{ $categoria->nombre }}</h3>
    <div class="row g-3">
        @foreach($categoria->libros as $libro)
        <div class="col-6 col-md-3 col-lg-2">
            <div class="card h-100 catalogo-card">
                <img src="{{ $libro->portada ? asset('storage/'.$libro->portada) : 'https://ui-avatars.com/api/?name='.$libro->titulo }}" 
                     class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title">{{ $libro->titulo }}</h6>
                    <p class="card-text text-muted">{{ $libro->autor }}</p>
                    <a href="{{ route('usuario.libro.detalle', $libro) }}" class="btn btn-primary mt-auto btn-sm">Ver</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach

@endsection
