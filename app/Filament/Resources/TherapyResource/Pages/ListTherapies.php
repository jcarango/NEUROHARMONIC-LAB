<?php

namespace App\Filament\Resources\TherapyResource\Pages;

use App\Filament\Resources\TherapyResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use App\Models\Therapy;
use Filament\Pages\Actions;

class ListTherapies extends ListRecords
{
    protected static string $resource = TherapyResource::class;

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')
                ->label('Terapia')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('description')
                ->label('Descripción')
                ->limit(50),

            Tables\Columns\IconColumn::make('play')
                ->label('Reproducir')
                ->icon('heroicon-o-play-circle')
                ->action(fn (Therapy $record) => $this->emit('playAudio', $record->audio))
                ->color('success'),
        ];
    }

    // Agrega esta parte para habilitar el botón de crear
    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),  // Esto agrega el botón "Crear Terapia"
        ];
    }
}
