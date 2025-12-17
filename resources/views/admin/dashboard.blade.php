@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content')

{{-- KPIs --}}
<div class="row">
    <div class="col-md-3">
        <div class="card kpi-card">
            <div class="kpi-icon kpi-primary">
                <i class="fas fa-book"></i>
            </div>
            <div class="kpi-content">
                <span class="kpi-label">Total Libros</span>
                <span class="kpi-value">{{ $totalLibros }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card kpi-card">
            <div class="kpi-icon kpi-success">
                <i class="fas fa-tags"></i>
            </div>
            <div class="kpi-content">
                <span class="kpi-label">Categorías</span>
                <span class="kpi-value">{{ $totalCategorias }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card kpi-card">
            <div class="kpi-icon kpi-warning">
                <i class="fas fa-copy"></i>
            </div>
            <div class="kpi-content">
                <span class="kpi-label">Ejemplares</span>
                <span class="kpi-value">{{ $totalEjemplares }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card kpi-card">
            <div class="kpi-icon kpi-danger">
                <i class="fas fa-users"></i>
            </div>
            <div class="kpi-content">
                <span class="kpi-label">Usuarios</span>
                <span class="kpi-value">{{ $totalUsuarios }}</span>
            </div>
        </div>
    </div>
</div>

{{-- GRÁFICOS --}}
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card dashboard-card">
            <div class="card-header">Libros por tipo</div>
            <div class="card-body">
                {!! $librosChart->container() !!}
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card dashboard-card">
            <div class="card-header">Préstamos últimos 7 días</div>
            <div class="card-body">
                {!! $prestamosChart->container() !!}
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card dashboard-card">
            <div class="card-header">Solicitudes pendientes por usuario</div>
            <div class="card-body">
                {!! $solicitudesChart->container() !!}
            </div>
        </div>
    </div>
</div>

@endsection

@section('footer')
    <div class="text-center">
        Biblioteca del IESTP“Pedro P. Díaz” | Copyright &copy; {{ date('Y') }} 
    </div>
@stop
@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
{!! $librosChart->script() !!}
{!! $prestamosChart->script() !!}
{!! $solicitudesChart->script() !!}
@stop
