<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return User::select('name', 'email', 'phone', 'address')->get(); // Cambia las columnas según sea necesario
    }

    public function headings(): array
    {
        return ['Nombre', 'Correo', 'Celular', 'Dirección'];
    }
}
