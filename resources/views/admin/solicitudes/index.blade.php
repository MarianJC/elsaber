@extends('adminlte::page')

@section('title', 'Solicitudes Pendientes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">
            <i class="fas fa-envelope fa-sm mr-2"></i>Solicitudes Pendientes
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
            <table id="tablaSolicitudes" class="table table-hover table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Libro</th>
                        <th>Ejemplar</th>
                        <th>Estado</th>
                        <th style="width: 140px">Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($solicitudes as $s)
                        <tr>
                            <td>SO-{{ str_pad($s->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $s->usuario->name }}</td>
                            <td>{{ $s->libro->titulo }}</td>
                            <td>{{ $s->ejemplar->codigo }}</td>

                            <td class="text-center">
                                <span
                                    class="badge-base 
                            {{ $s->estado === 'pendiente' ? 'badge-pendiente' : ($s->estado === 'cancelada' ? 'badge-cancelada' : 'badge-convertida') }}">
                                    {{ ucfirst($s->estado) }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if ($s->estado === 'pendiente')
                                    <form method="POST" action="{{ route('solicitudes.confirmar', $s) }}">
                                        @csrf
                                        <button class="btn-action btn-edit" title="Confirmar préstamo">
                                            <i class="fas fa-check"></i>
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
            $('#tablaSolicitudes').DataTable({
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
