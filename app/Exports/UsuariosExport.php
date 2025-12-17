<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsuariosExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::select('id','name','email','bloqueado_hasta','created_at','updated_at')->get();
    }

    public function headings(): array
    {
        return ['ID','Nombre','Email','Bloqueado Hasta','Creado','Actualizado'];
    }
}
