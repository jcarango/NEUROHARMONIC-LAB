<?php

namespace App\Filament\Resources\GpioResource\Pages;

use App\Filament\Resources\GpioResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGpios extends ListRecords
{
    protected static string $resource = GpioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
