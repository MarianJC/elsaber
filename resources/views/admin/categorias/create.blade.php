@extends('adminlte::page')

@section('title', 'Nueva categoría')

@section('content_header')
    <div class="d-flex align-items-center">
        <i class="fas fa-tags fa-lg mr-2"></i>
        <h1 class="mb-0">Nueva categoría</h1>
    </div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('categorias.store') }}">
                    @csrf

                    <div class="form-group">
                        <label class="font-weight-semibold">Nombre de la categoría:</label>
                        <input type="text"
                               name="nombre"
                               class="form-control form-control-md"
                               placeholder=""
                               value="{{ old('nombre') }}"
                               required>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('categorias.index') }}"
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

