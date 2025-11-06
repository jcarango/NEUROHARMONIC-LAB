<?php

namespace App\Exports;

use App\Models\Beneficiary;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BeneficiaryExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Beneficiary::select('name', 'lastname', 'sexo', 'email', 'phone', 'tipoidentificacion', 'identificacion')->get(); // Cambia las columnas según sea necesario
    }

    public function headings(): array
    {
        return ['Nombre', 'Apellido', 'Sexo', 'Correo', 'Celular', 'tipoidentificacion', 'Número'];
    }
}