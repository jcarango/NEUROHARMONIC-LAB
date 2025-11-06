<?php

namespace App\Filament\Resources\GpioResource\Pages;

use App\Filament\Resources\GpioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGpio extends EditRecord
{
    protected static string $resource = GpioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
