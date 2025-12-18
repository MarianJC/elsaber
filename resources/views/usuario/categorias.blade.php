@extends('layouts.public')

@section('content')
    <div class="row">
        {{-- Filtro de categorías --}}
        <div class="col-md-3 mb-3">
            <div class="card p-3">
                <h5>Filtrar</h5>
                <form method="GET" action="{{ route('usuario.catalogoFiltrado') }}">
                    @foreach ($categorias as $categoria)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                                id="cat{{ $categoria->id }}"
                                {{ in_array($categoria->id, request()->categorias ?? []) ? 'checked' : '' }}>
                            <label class="form-check-label" for="cat{{ $categoria->id }}">
                                {{ $categoria->nombre }}
                            </label>
                        </div>
                    @endforeach
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary mt-3">Filtrar</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Libros --}}
        <div class="col-md-9">
            @if ($libros->isEmpty())
                <p>No se encontraron libros.</p>
            @else
                {{-- Grid de libros sin scroll --}}
                <div class="row g-3">
                    @foreach ($libros as $libro)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card h-100 catalogo-card">
                                <img src="{{ $libro->portada ? asset('storage/' . $libro->portada) : 'https://ui-avatars.com/api/?name=' . $libro->titulo }}"
                                    class="card-img-top" style="height: 200px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ $libro->titulo }}</h6>
                                    <p class="card-text text-muted">{{ $libro->autor }}</p>
                                    <a href="{{ route('usuario.libro.detalle', $libro) }}"
                                        class="btn btn-primary mt-auto btn-sm">Ver</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
