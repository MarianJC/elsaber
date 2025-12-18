@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content')

    {{-- KPIs --}}
    <div class="row pt-4 pb-0">
        {{-- Total Libros --}}
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card text-center">
                <div class="kpi-icon kpi-primary mb-2">
                    <i class="fas fa-book"></i>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Total Libros</span>
                    <h3 class="kpi-value">{{ $totalLibros }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Categorías --}}
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card text-center">
                <div class="kpi-icon kpi-success mb-2">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Categorías</span>
                    <h3 class="kpi-value">{{ $totalCategorias }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Ejemplares --}}
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card text-center">
                <div class="kpi-icon kpi-warning mb-2">
                    <i class="fas fa-copy"></i>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Ejemplares</span>
                    <h3 class="kpi-value">{{ $totalEjemplares }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Usuarios --}}
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card text-center">
                <div class="kpi-icon kpi-danger mb-2">
                    <i class="fas fa-users"></i>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Usuarios</span>
                    <h3 class="kpi-value">{{ $totalUsuarios }}</h3>
                </div>
            </div>
        </div>
    </div>
    {{-- Gráficos --}}
    <div class="row p-3 pt-2">
        {{-- Libros por tipo --}}
        <div class="col-md-6 mb-4">
            <div class="card dashboard-card">
                <div class="card-header">Libros por tipo</div>
                <div class="card-body">
                    {!! $librosChart->container() !!}
                </div>
            </div>
        </div>

        {{-- Top 5 libros más prestados --}}
        <div class="col-md-6 mb-4">
            <div class="card dashboard-card">
                <div class="card-header">Top 5 Libros más prestados</div>
                <div class="card-body" >
                    {!! $librosTopChart->container() !!}
                </div>
            </div>
        </div>
    </div>

    {{-- Préstamos y solicitudes --}}
    <div class="card dashboard-card mb-4">
        <div class="card-header">
            Préstamos y solicitudes últimos {{ request('dias', 30) }} días
            <div class="float-right">
                <a href="{{ route('dashboard', ['dias' => 30]) }}" class="btn btn-sm btn-outline-primary">30 días</a>
                <a href="{{ route('dashboard', ['dias' => 15]) }}" class="btn btn-sm btn-outline-primary">15 días</a>
                <a href="{{ route('dashboard', ['dias' => 7]) }}" class="btn btn-sm btn-outline-primary">7 días</a>
            </div>
        </div>
        <div class="card-body" style="height: 350px;">
            {!! $chart->container() !!}
        </div>
    </div>

@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    {!! $librosChart->script() !!}
    {!! $librosTopChart->script() !!}
    {!! $chart->script() !!}
@stop
