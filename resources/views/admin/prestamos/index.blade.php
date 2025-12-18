@extends('adminlte::page')

@section('title', 'Préstamos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">
            <i class="fas fa-book fa-sm mr-2"></i>Préstamos
        </h1>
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

            <table id="tablaPrestamos" class="table table-hover table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Libro</th>
                        <th>Ejemplar</th>
                        <th>Inicio</th>
                        <th>Límite</th>
                        <th>Devolución</th>
                        <th>Estado</th>
                        <th style="width: 120px">Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($prestamos as $p)
                        <tr>
                            <td>PR-{{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $p->usuario->name }}</td>
                            <td>{{ $p->libro->titulo }}</td>
                            <td>{{ $p->ejemplar->codigo }}</td>
                            <td>{{ $p->fecha_prestamo }}</td>
                            <td>{{ $p->fecha_limite }}</td>
                            <td>{{ $p->fecha_devolucion ?? '-' }}</td>

                            <td class="text-center">
                                <span
                                    class="badge-base 
                                 {{ $p->estado === 'activo' ? 'badge-activo' : ($p->estado === 'devuelto' ? 'badge-devuelto' : 'badge-extraviado') }}">
                                    {{ ucfirst($p->estado) }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if (in_array($p->estado, ['activo', 'extraviado']))
                                    <form method="POST" action="{{ route('prestamos.devolver', $p) }}">
                                        @csrf
                                        <button class="btn-action btn-edit" title="Devolver">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
@stop
@section('js')
    <script>
        $(document).ready(function() {
            $('#tablaPrestamos').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json'
                },
                pageLength: 10,
                lengthChange: false,
                responsive: true,
                order: [[0, 'desc']]
            });
        });
    </script>
@stop
