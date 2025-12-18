@extends('layouts.public')

@section('content')
<div class="row">
    {{-- Sidebar --}}
    <div class="col-md-3">
        @include('usuario.sidebar')
    </div>

    {{-- Contenido principal --}}
    <div class="col-md-9">
        <div class="card shadow-sm rounded-4 p-4">
            <h3 class="mb-4">Mis Reservas</h3>

            @if ($reservas->isEmpty())
                <div class="alert alert-info rounded-4 shadow-sm">No tienes reservas activas.</div>
            @else
                <div class="table-responsive p-2">
                    <table id="reservasTable" class="table table-striped align-middle rounded-4" style="background:#fff;">
                        <thead>
                            <tr style="background: linear-gradient(90deg, #67abbf, #afd7de); color: #04142c;">
                                <th>#</th>
                                <th>Portada</th>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Ejemplar</th>
                                <th>Fecha Solicitud</th>
                                <th>Fecha Limite</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservas as $reserva)
                            <tr class="align-middle">
                                <td>SO-{{ str_pad($reserva->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <img src="{{ $reserva->libro->portada ? asset('storage/'.$reserva->libro->portada) : 'https://ui-avatars.com/api/?name='.$reserva->libro->titulo }}"
                                         alt="{{ $reserva->libro->titulo }}" style="width:50px; height:70px; object-fit:cover; border-radius:6px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
                                </td>
                                <td>{{ $reserva->libro->titulo }}</td>
                                <td>{{ $reserva->libro->autor ?? 'Desconocido' }}</td>
                                <td>{{ $reserva->ejemplar->codigo ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($reserva->created_at)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($reserva->fecha_limite_recoger)->format('d/m/Y H:i') }}</td>
                                <td>
                                    @php
                                        $estadoClass = match($reserva->estado) {
                                            'pendiente' => 'bg-warning text-dark',
                                            'aprobada' => 'bg-success',
                                            'cancelada' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill px-3 py-1 {{ $estadoClass }}">
                                        {{ ucfirst($reserva->estado) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@push('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        /* Card moderno */
        .card {
            background-color: #fff;
            border: none;
            box-shadow: 0 8px 20px rgba(4, 20, 44, 0.08);
        }

        /* Tabla moderna */
        #reservasTable {
            border-radius: 0.8rem;
            overflow: hidden;
        }
        #reservasTable tbody tr:hover {
            background-color: #f0f8fa;
            transition: background 0.3s;
        }
        #reservasTable th {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge {
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Buscador visual */
        #customSearchReservas {
            border-radius: 0.6rem;
            padding: 0.5rem 1rem;
            border: 1px solid #cce3e3;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        }
    </style>
@endpush

@push('scripts')
    <!-- jQuery y DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function () {
            var table = $('#reservasTable').DataTable({
                "language": {
                    "search": "Buscar:",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    },
                    "emptyTable": "No hay datos disponibles"
                },
                "pageLength": 5,
                "lengthMenu": [5, 10, 25, 50]
            });
        });
    </script>
@endpush
@endsection
