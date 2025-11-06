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

        if (isset($data['gpios']) && is_array($data['gpios'])) {
            // Preparar los datos para sincronizar
            $gpios = [];
            foreach ($data['gpios'] as $gpioData) {
                if (isset($gpioData['gpio_id'])) {
                    $gpios[$gpioData['gpio_id']] = [
                        'inicio' => $gpioData['inicio'],
                        'duracion' => $gpioData['duracion'],
                    ];
                }
            }

            // Sincronizar los datos con la tabla pivote
            $record->gpios()->sync($gpios);
        }

        return $record;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Cargar la relación "gpios" con los datos necesarios de la tabla pivote
        $this->record->load('gpios');
        $data['gpios'] = $this->record->gpios->map(function ($gpio) {
            return [
                'gpio_id' => $gpio->id, // ID del GPIO
                'inicio' => $gpio->pivot->inicio, // Campo de la tabla pivote
                'duracion' => $gpio->pivot->duracion, // Campo de la tabla pivote
            ];
        })->toArray();

        return $data;
    }

}
