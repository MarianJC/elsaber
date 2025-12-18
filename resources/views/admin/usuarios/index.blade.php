@extends('adminlte::page')

@section('title', 'Usuarios')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">
            <i class="fas fa-users fa-sm mr-2"></i>Usuarios Registrados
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
            <table id="tablaUsuarios" class="table table-hover table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th style="display:none">ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Bloqueo Activo</th>
                        <th>Última Sanción</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($usuarios as $user)
                        @php
                            $rol = $user->getRoleNames()->first();
                            $rolClase = match ($rol) {
                                'admin' => 'badge-base badge-admin',
                                'normal' => 'badge-base badge-normal',
                                'premium' => 'badge-base badge-premium',
                            };
                        @endphp
                        <tr>
                            <td style="display:none">{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">
                                <span class="badge-rol {{ $rolClase }}">
                                    {{ ucfirst($rol) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if ($user->tiene_bloqueo_activo)
                                    <span class="badge-base badge-si">Sí</span>
                                @else
                                    <span class="badge-base badge-no">No</span>
                                @endif
                            </td>

                            <td>
                                {{ $user->bloqueado_hasta ? $user->bloqueado_hasta->format('d/m/Y H:i') : '-' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('usuarios.edit', $user) }}" class="btn-action btn-edit">
                                    <i class="fas fa-pen"></i>
                                </a>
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
            $('#tablaUsuarios').DataTable({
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
