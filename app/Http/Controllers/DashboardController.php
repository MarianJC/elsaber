<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Charts\LibrosPorTipoChart;
use App\Charts\PrestamosPorDiaChart;
use App\Charts\SolicitudesPorUsuarioChart;
use App\Models\Libro;
use App\Models\Categoria;
use App\Models\Ejemplar;
use App\Models\User;
use App\Models\Prestamo;
use App\Models\Solicitud;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLibros = Libro::count();
        $totalCategorias = Categoria::count();
        $totalEjemplares = Ejemplar::count();
        $totalUsuarios = User::count();

        // Libros por tipo
        $fisicos = Libro::where('tipo','fisico')->count();
        $digitales = Libro::where('tipo','digital')->count();
        $librosChart = new LibrosPorTipoChart();
        $librosChart->labels(['Físicos','Digitales']);
        $librosChart->dataset('Libros por tipo','bar',[$fisicos,$digitales])
                    ->backgroundColor(['#4e73df','#1cc88a']);

        // Prestamos últimos 7 días
        $prestamosChart = new PrestamosPorDiaChart();
        $dias = [];
        $prestamosData = [];
        for($i=6; $i>=0; $i--){
            $dia = Carbon::now()->subDays($i);
            $dias[] = $dia->format('d-m');
            $prestamosData[] = Prestamo::whereDate('created_at',$dia)->count();
        }
        $prestamosChart->labels($dias);
        $prestamosChart->dataset('Préstamos últimos 7 días','line',$prestamosData)
                       ->backgroundColor('rgba(78, 115, 223, 0.1)')
                       ->color('#4e73df');

        // Solicitudes pendientes por usuario
        $usuarios = User::pluck('name');
        $solicitudesData = [];
        foreach($usuarios as $usuario){
            $solicitudesData[] = Solicitud::where('usuario_id',User::where('name',$usuario)->first()->id)
                                          ->where('estado','pendiente')
                                          ->count();
        }
        $solicitudesChart = new SolicitudesPorUsuarioChart();
        $solicitudesChart->labels($usuarios);
        $solicitudesChart->dataset('Solicitudes pendientes por usuario','bar',$solicitudesData)
                         ->backgroundColor('#1cc88a');

        return view('admin.dashboard', compact(
            'totalLibros',
            'totalCategorias',
            'totalEjemplares',
            'totalUsuarios',
            'librosChart',
            'prestamosChart',
            'solicitudesChart'
        ));
    }
}

