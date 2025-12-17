@extends('adminlte::page')

@section('title', 'Editar categoría')

@section('content_header')
    <div class="d-flex align-items-center">
        <i class="fas fa-edit fa-lg mr-2"></i>
        <h1 class="mb-0">Editar categoría</h1>
    </div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('categorias.update', $categoria) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="font-weight-semibold">Nombre de la categoría:</label>
                        <input type="text"
                               name="nombre"
                               class="form-control form-control-md"
                               value="{{ old('nombre', $categoria->nombre) }}"
                               required>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('categorias.index') }}"
                           class="btn btn-secondary mr-2">
                            Cancelar
                        </a>

                        <button class="btn btn-info">
                            Actualizar
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
