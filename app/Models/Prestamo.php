<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'libro_id',
        'ejemplar_id',
        'fecha_prestamo',
        'fecha_limite',
        'fecha_devolucion',
        'estado'
    ];

    protected $dates = [
        'fecha_prestamo',
        'fecha_limite',
        'fecha_devolucion'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }
    
    public function ejemplar()
    {
        return $this->belongsTo(Ejemplar::class);
    }
}
