<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class LibrosPorTipoChart extends Chart
{
    /**
     * Initializes the chart.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->options([
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => "
    {
        legend: {
            display: true,
            position: 'bottom'
        }
    }
    ",
            'cutout' => '65%' // solo para doughnut
        ]);
    }
}
