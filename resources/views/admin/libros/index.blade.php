@extends('adminlte::page')

@section('title', 'Libros')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">
            <i class="fas fa-book fa-sm mr-2"></i>Libros
        </h1>

        <a href="{{ route('libros.create') }}" class="btn btn-info">
            <i class="fas fa-plus-circle"></i> Nuevo Libro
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
            <table id="tablaLibros" class="table table-hover table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th style="display:none">ID</th>
                        <th>Portada</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Tipo</th>
                        <th>Stock</th>
                        <th style="width: 160px">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($libros as $l)
                        <tr>
                            <td style="display:none">{{ $l->id }}</td>
                            <td class="text-center">
                                @if ($l->portada)
                                    <img src="{{ asset('storage/' . $l->portada) }}" alt="Portada"
                                        style="height: 60px; width: auto;">
                                @else
                                    <span class="text-muted">Sin portada</span>
                                @endif
                            </td>

                            <td>{{ $l->titulo }}</td>
                            <td>{{ $l->autor }}</td>

                            <td class="text-center">
                                @if ($l->tipo === 'fisico')
                                    <span class="badge-base badge-fisico">Físico</span>
                                @else
                                    <span class="badge-base badge-digital">Digital</span>
                                @endif
                            </td>

                            <td class="text-center">
                                {{ $l->ejemplares()->where('estado', 'disponible')->count() }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('libros.edit', $l) }}" class="btn-action btn-edit" title="Editar">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <button class="btn-action btn-delete" data-toggle="modal"
                                    data-target="#modalEliminar{{ $l->id }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        {{-- MODAL ELIMINAR --}}
                        <div class="modal fade" id="modalEliminar{{ $l->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header bg-danger">
                                        <h5 class="modal-title text-white">Confirmar eliminación</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">×</button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <p>¿Eliminar el libro:<br><strong>{{ $l->titulo }}</strong>?</p>
                                    </div>

                                    <div class="modal-footer justify-content-between">
                                        <button class="btn btn-secondary btn-sm" data-dismiss="modal">Cancelar</button>

                                        <form action="{{ route('libros.destroy', $l) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Eliminar</button>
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
            $('#tablaLibros').DataTable({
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
