<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class SolicitudesPorUsuarioChart extends Chart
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

        $this->dataset('Solicitudes pendientes por usuario', 'bar', $data)
             ->backgroundColor('#1cc88a')
             ->color('#1cc88a');
    }
}
