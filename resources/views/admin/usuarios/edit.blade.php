@extends('adminlte::page')

@section('title', 'Editar usuario')

@section('content_header')
<div class="d-flex align-items-center">
    <i class="fas fa-edit fa-lg mr-2"></i>
    <h1 class="mb-0">Editar Usuario</h1>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nombre:</label>
                            <input type="text"
                                   name="name"
                                   class="form-control form-control-md"
                                   value="{{ old('name', $usuario->name) }}"
                                   required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Email:</label>
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-md"
                                   value="{{ old('email', $usuario->email) }}"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Rol:</label>
                        <select name="role" class="form-control form-control-md" required>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}"
                                    {{ $usuario->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('usuarios.index') }}"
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
