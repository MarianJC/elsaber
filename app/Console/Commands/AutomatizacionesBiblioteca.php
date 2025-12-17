<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Solicitud;
use App\Models\Prestamo;
use Carbon\Carbon;

class AutomatizacionesBiblioteca extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'biblioteca:automatizar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expira solicitudes, marca extraviados y libera ejemplares automáticamente';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //1. Expirar solicitudes pendientes > 24h
        $pendientes = Solicitud::where('estado', 'pendiente')
            ->where('fecha_limite_recoger', '<', now())
            ->get();

        foreach ($pendientes as $s) {
            // liberar ejemplar
            if ($s->ejemplar) {
                $s->ejemplar->update(['estado' => 'disponible']);
            }

            // cancelar solicitud
            $s->update(['estado' => 'cancelada']);
        }

        $this->info('Solicitudes expiradas procesadas');

        //2. Marcar préstamos > 30 días como extraviados
        $prestamos = Prestamo::where('estado', 'activo')
            ->where('fecha_limite', '<', now()->subDays(30))
            ->get();

        foreach ($prestamos as $p) {
            // marcar préstamo
            $p->update(['estado' => 'extraviado']);

            // ejemplar extraviado
            $p->ejemplar->update(['estado' => 'extraviado']);

            // bloquear usuario
            $p->usuario->update(['bloqueado_hasta' => now()->addYears(100)]); // simulamos indefinido
        }

        $this->info('Préstamos extraviados procesados');
    }
}
