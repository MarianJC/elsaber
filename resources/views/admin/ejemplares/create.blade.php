@extends('adminlte::page')

@section('title', 'Nuevo ejemplar')

@section('content_header')
<h1><i class="fas fa-plus-circle mr-2"></i>Nuevo ejemplar</h1>
@stop

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST" action="{{ route('ejemplares.store') }}">
            @csrf

            <div class="form-group">
                <label>Libro</label>
                <select name="libro_id"
                        class="form-control form-control-md">
                    @foreach($libros as $libro)
                        <option value="{{ $libro->id }}">
                            {{ $libro->titulo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Código del ejemplar</label>
                <input type="text"
                       name="codigo"
                       class="form-control form-control-md"
                       required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('ejemplares.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>

                <button class="btn btn-info">
                    <i class="fas fa-save"></i> Guardar
                </button>
            </div>
        </form>

    </div>
</div>
@stop
