@extends('adminlte::page')

@section('title', 'Nuevo ejemplar')

@section('content_header')
    <div class="d-flex align-items-center">
        <i class="fas fa-plus-circle fa-lg mr-2"></i>
        <h1 class="mb-0">Nuevo Ejemplar</h1>
    </div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('ejemplares.store') }}">
                    @csrf

                    <div class="form-group">
                        <label>Libro:</label>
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
                        <label>Código del ejemplar:</label>
                        <input type="text"
                               name="codigo"
                               class="form-control form-control-md"
                               required>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('ejemplares.index') }}"
                           class="btn btn-secondary mr-2">
                            Cancelar
                        </a>

                        <button class="btn btn-info">
                            Guardar
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
