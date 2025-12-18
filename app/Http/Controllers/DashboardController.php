<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Charts\LibrosPorTipoChart;
use App\Charts\LibrosTopChart;
use App\Charts\PrestamosSolicitudesChart;
use App\Models\Libro;
use App\Models\Categoria;
use App\Models\Ejemplar;
use App\Models\User;
use App\Models\Prestamo;
use App\Models\Solicitud;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ======================
        // KPIs
        // ======================
        $totalLibros = Libro::count();
        $totalCategorias = Categoria::count();
        $totalEjemplares = Ejemplar::count();
        $totalUsuarios = User::count();

        // ======================
        // Doughnut: Libros por tipo
        // ======================
        $fisicos   = Libro::where('tipo', 'fisico')->count();
        $digitales = Libro::where('tipo', 'digital')->count();

        $librosChart = new LibrosPorTipoChart();
        $librosChart->labels(['Físicos', 'Digitales']);
        $librosChart->dataset('Libros por tipo', 'doughnut', [
            $fisicos,
            $digitales
        ])->backgroundColor([
            '#02162d', 
            '#8bbfce' 
        ]);

        // ======================
        // Gráfico: Top N Libros más prestados
        // ======================
        $topLibros = Prestamo::select('libro_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('libro_id')
            ->orderByDesc('total')
            ->take(5)
            ->with('libro')
            ->get();

        $labelsTop = $topLibros->map(fn($t) => $t->libro->titulo)->toArray();
        $dataTop = $topLibros->pluck('total')->toArray();

        $librosTopChart = new LibrosTopChart();
        $librosTopChart->labels($labelsTop); // las etiquetas: títulos de libros
        $librosTopChart->dataset('Prestamos', 'bar', $dataTop) // un solo dataset
            ->backgroundColor([
                '#67abbf',
                '#8bbfce',
                '#cce3e3',
                '#5b969c',
                '#c5c8c8'
            ]);

        // ======================
        // GRAFICO 03
        // ======================
        $dias = $request->input('dias', 30); // por defecto 30 días
        $hoy = Carbon::today();
        $inicio = $hoy->copy()->subDays($dias - 1);

        // Crear array de etiquetas: últimos $dias
        $labels = [];
        for ($i = 0; $i < $dias; $i++) {
            $labels[] = $inicio->copy()->addDays($i)->format('d/m');
        }
        // ======================
        // Datos: préstamos
        // ======================
        $prestamosData = [];
        for ($i = 0; $i < $dias; $i++) {
            $fecha = $inicio->copy()->addDays($i)->toDateString();
            $prestamosData[] = Prestamo::whereDate('created_at', $fecha)->count();
        }
        // ======================
        // Datos: solicitudes
        // ======================
        $solicitudesData = [];
        for ($i = 0; $i < $dias; $i++) {
            $fecha = $inicio->copy()->addDays($i)->toDateString();
            $solicitudesData[] = Solicitud::whereDate('created_at', $fecha)->count();
        }

        $chart = new PrestamosSolicitudesChart();
        $chart->labels($labels);

        // Dataset de Préstamos
        $chart->dataset('Préstamos', 'line', $prestamosData)
            ->color('#67abbf')               
            ->backgroundColor('rgba(103,171,191,0.2)') 
            ->fill(true);

        // Dataset de Solicitudes
        $chart->dataset('Solicitudes', 'line', $solicitudesData)
            ->color('#c6b2ef')                
            ->backgroundColor('rgba(223,214,243,0.2)')
            ->fill(true);

        // ======================
        // Retornar vista con todos los gráficos
        // ======================
        return view('admin.dashboard', compact(
            'totalLibros',
            'totalCategorias',
            'totalEjemplares',
            'totalUsuarios',
            'librosChart',
            'librosTopChart',
            'chart'
        ));
    }
}
