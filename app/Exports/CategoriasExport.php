<?php

namespace App\Exports;

use App\Models\Categoria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CategoriasExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Categoria::select('id','nombre','created_at','updated_at')->get();
    }

    public function headings(): array
    {
        return ['ID','Nombre','Creado','Actualizado'];
    }
}
