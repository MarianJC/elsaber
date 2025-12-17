<?php

namespace App\Exports;

use App\Models\Solicitud;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class SolicitudesExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Cargamos las relaciones usuario y libro para no hacer n+1 queries
        return Solicitud::with(['usuario', 'libro', 'ejemplar'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Usuario',
            'Libro',
            'Ejemplar',
            'Estado',
            'Fecha Límite Recoger',
            'Creado',
            'Actualizado'
        ];
    }

    public function map($solicitud): array
    {
        return [
            $solicitud->id,
            $solicitud->usuario ? $solicitud->usuario->name : null,
            $solicitud->libro ? $solicitud->libro->titulo : null,
            $solicitud->ejemplar ? $solicitud->ejemplar->codigo : null,
            $solicitud->estado,
            $solicitud->fecha_limite_recoger 
            ? Carbon::parse($solicitud->fecha_limite_recoger)->format('Y-m-d') 
            : null,
            $solicitud->created_at->format('Y-m-d H:i:s'),
            $solicitud->updated_at->format('Y-m-d H:i:s')
        ];
    }
}
