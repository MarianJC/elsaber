<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'libro_id',
        'ejemplar_id',
        'estado',
        'fecha_limite_recoger'
    ];

    protected $dates = ['fecha_limite_recoger'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function libro()
    {
        return $this->belongsTo(Libro::class, 'libro_id');
    }

    public function ejemplar()
    {
        return $this->belongsTo(Ejemplar::class);
    }
}
