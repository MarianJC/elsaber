<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Prestamo;
use App\Models\Solicitud;

/**
 * @method \Illuminate\Database\Eloquent\Relations\HasMany prestamos()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany solicitudes()
 * @method $this assignRole(string $role)
 * @method bool hasRole(string|array $roles)
 */

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bloqueado_hasta'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'bloqueado_hasta' => 'datetime',
    ];

    public function getTieneBloqueoActivoAttribute()
    {
        return $this->bloqueado_hasta && now()->lt($this->bloqueado_hasta);
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'usuario_id');
    }

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class, 'usuario_id');
    }

    public function estadoSolicitud()
    {
        $now = now();

        // Bloqueo temporal por retraso
        if ($this->bloqueado_hasta && $now->lt($this->bloqueado_hasta)) {
            $dias = $now->diffInDays($this->bloqueado_hasta);
            return [
                'puede' => false,
                'razon' => "Usuario bloqueado por retraso"
            ];
        }

        // Contar préstamos activos + solicitudes pendientes
        $totalActivos = $this->prestamos()->where('estado', 'activo')->count()
            + $this->solicitudes()->where('estado', 'pendiente')->count();

        $max = $this->hasRole('premium') ? 5 : 2;

        if ($totalActivos >= $max) {
            return [
                'puede' => false,
                'razon' => "Límite de préstamos alcanzado"
            ];
        }

        return ['puede' => true, 'razon' => null];
    }
}
