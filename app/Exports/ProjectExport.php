<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProjectExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Project::select('name', 'motiv', 'observations')->get(); // Cambia las columnas según sea necesario
    }

    public function headings(): array
    {
        return ['Nombre', 'Motivo', 'Observaciones'];
    }
}
