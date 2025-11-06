<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions; // Importa el espacio de nombres Actions
use Filament\Resources\Pages\ListRecords;
use App\Exports\UsersExport; // Asegúrate de importar tu exportador
use Maatwebsite\Excel\Facades\Excel; // Asegúrate de importar la fachada de Excel

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(), // Botón para crear

            // Botón para exportar
            Actions\Action::make('export')
                ->label('Exportar a Excel')
                ->action(function () {
                    return Excel::download(new UsersExport, 'UsersExport.xlsx');
                })
                ->color('warning'),
        ];
    }
}
