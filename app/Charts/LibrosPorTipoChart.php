<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use App\Models\Libro;

class LibrosPorTipoChart extends Chart
{
    /**
     * Initializes the chart.
     *
     * @return void
     */
    public function __construct(array $data = [])
    {
        parent::__construct();

        $this->labels(['Físicos', 'Digitales']);

        $this->dataset('Libros por tipo', 'bar', $data)
             ->backgroundColor(['#4CAF50','#2196F3']);
    }
}
