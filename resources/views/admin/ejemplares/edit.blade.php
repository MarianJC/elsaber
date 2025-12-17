@extends('adminlte::page')

@section('title', 'Editar ejemplar')

@section('content_header')
<h1><i class="fas fa-edit mr-2"></i>Editar Ejemplar</h1>
@stop

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST"
              action="{{ route('ejemplares.update',$ejemplar) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Libro:</label>
                <select name="libro_id"
                        class="form-control form-control-md">
                    @foreach($libros as $libro)
                        <option value="{{ $libro->id }}"
                            {{ $ejemplar->libro_id == $libro->id ? 'selected' : '' }}>
                            {{ $libro->titulo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Código:</label>
                <input type="text"
                       name="codigo"
                       class="form-control form-control-md"
                       value="{{ $ejemplar->codigo }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('ejemplares.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>

                <button class="btn btn-info">
                    <i class="fas fa-save"></i> Actualizar
                </button>
            </div>
        </form>

    </div>
</div>
@stop
