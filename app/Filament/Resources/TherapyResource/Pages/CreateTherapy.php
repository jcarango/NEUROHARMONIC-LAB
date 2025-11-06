<?php

namespace App\Filament\Resources\TherapyResource\Pages;

use App\Filament\Resources\TherapyResource;
use App\Models\Therapy;
use Filament\Resources\Pages\CreateRecord;

class CreateTherapy extends CreateRecord
{
    protected static string $resource = TherapyResource::class;

    protected function handleRecordCreation(array $data): Therapy
    {
        $therapy = Therapy::create($data);

        // Utilizar attach para añadir registros en la tabla pivote
        if (isset($data['gpios'])) {
            foreach ($data['gpios'] as $gpioData) {
                $therapy->gpios()->attach($gpioData['gpio_id'], [
                    'inicio' => $gpioData['inicio'],
                    'duracion' => $gpioData['duracion'],
                ]);
            }
        }

        return $therapy;
    }

}

