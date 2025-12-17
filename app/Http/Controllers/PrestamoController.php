<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitud;
use App\Models\Prestamo;
use App\Exports\PrestamosExport;
use App\Exports\SolicitudesExport;
use Maatwebsite\Excel\Facades\Excel;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        $prestamos = Prestamo::with('usuario', 'libro', 'ejemplar')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($request->has('export') && $request->export == 'excel') {
            return Excel::download(new PrestamosExport, 'prestamos.xlsx');
        }

        return view('admin.prestamos.index', compact('prestamos'));
    }

    // Ver solicitudes pendientes
    public function solicitudes(Request $request)
    {
        if ($request->has('export') && $request->export == 'excel') {
            return Excel::download(new SolicitudesExport, 'solicitudes.xlsx');
        }

        $solicitudes = Solicitud::where('estado', 'pendiente')
            ->with('usuario', 'libro', 'ejemplar')
            ->get();

        return view('admin.solicitudes.index', compact('solicitudes'));
    }

    // Confirmar solicitud → crear préstamo
    public function confirmar(Solicitud $solicitud)
    {
        $usuario = $solicitud->usuario;

        // días según rol
        $dias = $usuario->hasRole('premium') ? 15 : 7;

        // crear préstamo
        $prestamo = Prestamo::create([
            'usuario_id' => $usuario->id,
            'libro_id' => $solicitud->libro_id,
            'ejemplar_id' => $solicitud->ejemplar_id,
            'fecha_prestamo' => now(),
            'fecha_limite' => now()->addDays($dias),
            'estado' => 'activo',
        ]);

        // actualizar ejemplar
        $solicitud->ejemplar->update(['estado' => 'prestado']);

        // actualizar solicitud
        $solicitud->update(['estado' => 'convertida']);

        return back()->with('success', 'Préstamo confirmado');
    }

    // Devolver libro

    public function devolver(Prestamo $prestamo)
    {
        $usuario = $prestamo->usuario;

        // Registrar fecha de devolución
        $prestamo->update([
            'estado' => 'devuelto',
            'fecha_devolucion' => now(),
        ]);

        // Liberar el ejemplar
        $prestamo->ejemplar->update(['estado' => 'disponible']);

        // Obtener todos los préstamos activos vencidos del usuario
        $prestamosVencidos = $prestamo->usuario->prestamos()
            ->where('estado', 'activo')
            ->get()
            ->filter(fn($p) => now()->gt($p->fecha_limite));

        // Si hay retrasos pendientes, bloquear por el mayor retraso
        if ($prestamosVencidos->isNotEmpty()) {
            $maxDiasRetraso = $prestamosVencidos
                ->map(fn($p) => now()->diffInDays($p->fecha_limite))
                ->max();

            $prestamo->usuario->update([
                'bloqueado_hasta' => now()->addDays($maxDiasRetraso)
            ]);
        } else {
            // Si no hay retrasos → desbloquear
            $prestamo->usuario->update(['bloqueado_hasta' => null]);
        }

        return back()->with('success', 'Devolución registrada correctamente.');
    }
}
