<?php

namespace App\Exports;

use App\Models\Libro;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LibrosExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // Traemos todos los libros con sus categorías
    public function collection()
    {
        return Libro::with('categorias')->get();
    }

    // Definimos las columnas del Excel
    public function headings(): array
    {
        return ['ID', 'Título', 'Autor', 'Sinopsis', 'Tipo', 'Categorías', 'Drive File ID'];
    }

    // Mapear cada fila para incluir las categorías como texto concatenado
    public function map($libro): array
    {
        return [
            $libro->id,
            $libro->titulo,
            $libro->autor,
            $libro->sinopsis,
            $libro->tipo,
            $libro->categorias->pluck('nombre')->join(', '), // Concatenamos nombres
            $libro->drive_file_id
        ];
    }
}

