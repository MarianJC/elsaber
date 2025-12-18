@extends('adminlte::page')

@section('title', 'Ejemplares')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">
            <i class="fas fa-copy fa-sm mr-2"></i>Ejemplares
        </h1>

        <a href="{{ route('ejemplares.create') }}" class="btn btn-info">
            <i class="fas fa-plus-circle"></i> Nuevo Ejemplar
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
            <table id="tablaEjemplares" class="table table-hover table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th style="display:none">ID</th>
                        <th>Código</th>
                        <th>Libro</th>
                        <th>Estado</th>
                        <th style="width: 140px">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($ejemplares as $e)
                        <tr>
                            <td style="display:none">{{ $e->id }}</td>
                            <td>{{ $e->codigo }}</td>
                            <td>{{ $e->libro->titulo }}</td>

                            <td class="text-center">
                                <span class="badge-base badge-{{ $e->estado }}">
                                    {{ ucfirst($e->estado) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('ejemplares.edit', $e) }}" class="btn-action btn-edit" title="Editar">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <button class="btn-action btn-delete" data-toggle="modal"
                                    data-target="#modalEliminar{{ $e->id }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        {{-- MODAL ELIMINAR --}}
                        <div class="modal fade" id="modalEliminar{{ $e->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header bg-danger">
                                        <h5 class="modal-title text-white">
                                            Confirmar eliminación
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">×</button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <p>¿Eliminar el ejemplar <strong>{{ $e->codigo }}</strong>?</p>
                                    </div>

                                    <div class="modal-footer justify-content-between">
                                        <button class="btn btn-secondary btn-sm" data-dismiss="modal">
                                            Cancelar
                                        </button>

                                        <form action="{{ route('ejemplares.destroy', $e) }}" method="POST">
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
            $('#tablaEjemplares').DataTable({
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
