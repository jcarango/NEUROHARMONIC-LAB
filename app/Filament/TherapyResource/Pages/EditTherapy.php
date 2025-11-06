<?php

namespace App\Filament\Resources\TherapyResource\Pages;

use App\Filament\Resources\TherapyResource;
use App\Models\Therapy;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditTherapy extends EditRecord
{
    protected static string $resource = TherapyResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        // Limpiar la relación existente y luego añadir las nuevas entradas
        $record->gpios()->detach();

        if (isset($data['gpios'])) {
            foreach ($data['gpios'] as $gpioData) {
                $record->gpios()->attach($gpioData['gpio_id'], [
                    'inicio' => $gpioData['inicio'],
                    'duracion' => $gpioData['duracion'],
                ]);
            }
        }

        return $record;
    }

}
