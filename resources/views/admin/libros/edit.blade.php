@extends('adminlte::page')

@section('title', 'Editar libro')

@section('content_header')
<div class="d-flex align-items-center">
    <i class="fas fa-edit fa-lg mr-2"></i>
    <h1 class="mb-0">Editar Libro</h1>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <form method="POST"
                      action="{{ route('libros.update', $libro) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Título:</label>
                            <input type="text"
                                   name="titulo"
                                   class="form-control form-control-md"
                                   value="{{ old('titulo', $libro->titulo) }}"
                                   required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Autor:</label>
                            <input type="text"
                                   name="autor"
                                   class="form-control form-control-md"
                                   value="{{ old('autor', $libro->autor) }}"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Sinopsis:</label>
                        <textarea name="sinopsis"
                                  class="form-control form-control-md"
                                  rows="2"
                                  required>{{ old('sinopsis', $libro->sinopsis) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tipo:</label>
                            <select name="tipo"
                                    class="form-control form-control-md">
                                <option value="fisico" {{ $libro->tipo == 'fisico' ? 'selected' : '' }}>Físico</option>
                                <option value="digital" {{ $libro->tipo == 'digital' ? 'selected' : '' }}>Digital</option>
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>ID Google Drive:</label>
                            <input type="text"
                                   name="drive_file_id"
                                   class="form-control form-control-md"
                                   value="{{ $libro->drive_file_id }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Categorías:</label>
                        <div class="row">
                            @foreach($categorias as $c)
                                <div class="col-md-4">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox"
                                               class="custom-control-input"
                                               id="cat{{ $c->id }}"
                                               name="categorias[]"
                                               value="{{ $c->id }}"
                                               {{ $libro->categorias->contains($c->id) ? 'checked' : '' }}>
                                        <label class="custom-control-label"
                                               for="cat{{ $c->id }}">
                                            {{ $c->nombre }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Portada:</label>
                        <input type="file"
                               name="portada"
                               class="form-control form-control-md">

                        @if($libro->portada)
                            <img src="{{ asset('storage/'.$libro->portada) }}"
                                 class="img-thumbnail mt-2"
                                 width="120">
                        @endif
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('libros.index') }}"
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
