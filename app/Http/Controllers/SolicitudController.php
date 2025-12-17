<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use App\Models\Solicitud;
use App\Models\Ejemplar;
use Illuminate\Support\Facades\Auth;

class SolicitudController extends Controller
{
    public function store(Libro $libro)
    {
        /** @var \App\Models\User $usuario */
        $usuario = auth()->user();

        if ($libro->tipo === 'digital') {
            abort(403);
        }

        // Usuario bloqueado temporalmente
        if ($usuario->bloqueado_hasta && now()->lt($usuario->bloqueado_hasta)) {
            return response()->json(['error' => 'Usuario bloqueado'], 403);
        }

        // Límite por rol
        $max = $usuario->hasRole('premium') ? 5 : 2;

        // Contar préstamos activos + solicitudes pendientes
        $totalActivos = $usuario->prestamos()->where('estado', 'activo')->count()
            + Solicitud::where('usuario_id', $usuario->id)
            ->where('estado', 'pendiente')
            ->count();

        if ($totalActivos >= $max) {
            return response()->json(['error' => 'Límite de préstamos alcanzado'], 403);
        }

        // Ejemplar disponible
        $ejemplar = Ejemplar::where('libro_id', $libro->id)
            ->where('estado', 'disponible')
            ->first();

        if (!$ejemplar) {
            return response()->json(['error' => 'No hay ejemplares disponibles'], 403);
        }

        // Reservar ejemplar
        $ejemplar->update(['estado' => 'reservado']);

        // Crear solicitud
        Solicitud::create([
            'usuario_id' => $usuario->id,
            'libro_id' => $libro->id,
            'ejemplar_id' => $ejemplar->id,
            'estado' => 'pendiente',
            'fecha_limite_recoger' => now()->addHours(24),
        ]);

        return response()->json(['success' => true]);
    }
}
