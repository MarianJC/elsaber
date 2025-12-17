@extends('layouts.public')

@section('content')
<div class="row">
    {{-- Filtro de categorías --}}
    <div class="col-md-3 mb-3">
        <div class="card p-3">
            <h5>Filtrar por categorías</h5>
            <form method="GET" action="{{ route('usuario.catalogoFiltrado') }}">
                @foreach($categorias as $categoria)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                               id="cat{{ $categoria->id }}"
                               {{ in_array($categoria->id, request()->categorias ?? []) ? 'checked' : '' }}>
                        <label class="form-check-label" for="cat{{ $categoria->id }}">
                            {{ $categoria->nombre }}
                        </label>
                    </div>
                @endforeach
                <button type="submit" class="btn btn-primary mt-3">Filtrar</button>
            </form>
        </div>
    </div>

    {{-- Libros --}}
    <div class="col-md-9">
        @if($libros->isEmpty())
            <p>No se encontraron libros.</p>
        @else
            {{-- Scroll horizontal similar al catálogo principal --}}
            <div class="d-flex overflow-auto gap-3 py-2">
                @foreach($libros as $libro)
                    <div class="card catalogo-card flex-shrink-0" style="width: 14rem;">
                        <img src="{{ $libro->portada ? asset('storage/'.$libro->portada) : 'https://ui-avatars.com/api/?name='.$libro->titulo }}" 
                             class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $libro->titulo }}">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">{{ $libro->titulo }}</h6>
                            <p class="card-text text-muted">{{ $libro->autor ?? 'Autor desconocido' }}</p>
                            <a href="{{ route('usuario.libro.detalle', $libro) }}" class="btn btn-primary mt-auto btn-sm">Ver</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
