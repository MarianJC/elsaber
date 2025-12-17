<?php

namespace App\Exports;

use App\Models\Prestamo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class PrestamosExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Cargamos relaciones usuario, libro y ejemplar
        return Prestamo::with(['usuario', 'libro', 'ejemplar'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Usuario',
            'Libro',
            'Ejemplar Código',
            'Fecha Préstamo',
            'Fecha Límite',
            'Fecha Devolución',
            'Estado',
            'Creado',
            'Actualizado'
        ];
    }

    public function map($prestamo): array
    {
        return [
            $prestamo->id,
            $prestamo->usuario ? $prestamo->usuario->name : null,
            $prestamo->libro ? $prestamo->libro->titulo : null,
            $prestamo->ejemplar ? $prestamo->ejemplar->codigo : null,
            $prestamo->fecha_prestamo ? Carbon::parse($prestamo->fecha_prestamo)->format('Y-m-d') : null,
            $prestamo->fecha_limite ? Carbon::parse($prestamo->fecha_limite)->format('Y-m-d') : null,
            $prestamo->fecha_devolucion ? Carbon::parse($prestamo->fecha_devolucion)->format('Y-m-d') : null,
            $prestamo->estado,
            $prestamo->created_at->format('Y-m-d H:i:s'),
            $prestamo->updated_at->format('Y-m-d H:i:s')
        ];
    }
}
