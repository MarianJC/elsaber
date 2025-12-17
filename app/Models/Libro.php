<?php

namespace App\Models;

use App\Models\Ejemplar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'autor',
        'sinopsis',
        'tipo',
        'portada',
        'drive_file_id'
    ];

    public function categorias()
    {
        return $this->belongsToMany(Categoria::class);
    }

    public function ejemplares()
    {
        return $this->hasMany(Ejemplar::class);
    }

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }

    // Relación con préstamos a través de ejemplares
    public function prestamos()
    {
        return $this->hasManyThrough(
            Prestamo::class,
            Ejemplar::class,
            'libro_id',      // Foreign key en la tabla ejemplares
            'ejemplar_id',   // Foreign key en la tabla préstamos
            'id',            // Local key en libros
            'id'             // Local key en ejemplares
        );
    }
}
