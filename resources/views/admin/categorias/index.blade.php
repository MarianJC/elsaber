@extends('adminlte::page')

@section('title', 'Categorías')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0"><i class="fas fa-tags fa-sm mr-2"></i>Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="btn btn-info">
            <i class="fas fa-plus-circle"></i> Nueva Categoría
        </a>
    </div>
@stop

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-center align-items-center">

            <a href="{{ route('usuarios.index') }}?export=excel" class="btn btn-export">
                <i class="fas fa-file-excel mr-1"></i> Exportar Excel
            </a>
        </div>
        <div class="card-body">

            <table id="tablaCategorias" class="table table-hover table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th style="display:none">ID</th>
                        <th>Nombre</th>
                        <th style="width: 160px">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categorias as $c)
                        <tr>
                            <td style="display:none">{{ $c->id }}</td>
                            <td>{{ $c->nombre }}</td>
                            <td class="text-center">
                                <a href="{{ route('categorias.edit', $c) }}" class="btn-action btn-edit" title="Editar">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <button class="btn-action btn-delete" data-toggle="modal"
                                    data-target="#modalEliminar{{ $c->id }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <div class="modal fade" id="modalEliminar{{ $c->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header bg-danger">
                                        <h5 class="modal-title text-white">
                                            Confirmar eliminación
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">
                                            ×
                                        </button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <p>¿Deseas eliminar la categoría: <strong>{{ $c->nombre }}</strong>?</p>

                                    </div>

                                    <div class="modal-footer justify-content-between">
                                        <button class="btn btn-secondary btn-sm" data-dismiss="modal">
                                            Cancelar
                                        </button>

                                        <form action="{{ route('categorias.destroy', $c) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
@stop
@section('js')
    <script>
        $(document).ready(function() {
            $('#tablaCategorias').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json'
                },
                pageLength: 10,
                lengthChange: false,
                responsive: true,
                order: [
                    [0, 'desc']
                ],
                columnDefs: [{
                    targets: 0,
                    visible: false,
                    searchable: false
                }]
            });
        });
    </script>
@stop
