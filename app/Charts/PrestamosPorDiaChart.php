<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class PrestamosPorDiaChart extends Chart
{
    /**
     * Initializes the chart.
     *
     * @param array $data Opcional: datos para el chart
     * @param array $labels Opcional: etiquetas para el chart
     */
    public function __construct(array $data = [], array $labels = [])
    {
        parent::__construct();

        if(!empty($labels)){
            $this->labels($labels);
        }

        $this->dataset('Préstamos últimos 7 días', 'line', $data)
             ->backgroundColor('rgba(78, 115, 223, 0.1)')
             ->color('#4e73df')
             ->fill(true); // opcional, rellena el área bajo la línea
    }
}
