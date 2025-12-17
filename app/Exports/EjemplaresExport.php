<?php

namespace App\Exports;

use App\Models\Ejemplar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EjemplaresExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Ejemplar::select('id','libro_id','codigo','estado','created_at','updated_at')->get();
    }

    public function headings(): array
    {
        return ['ID','Libro ID','Código','Estado','Creado','Actualizado'];
    }
}
