<?php

use App\Models\TherapyGpio;
use App\Models\Therapy;

class GpioController extends Controller
{
    public function sendGpioSequence(Request $request)
    {
        // Obtener la terapia por ID
        $therapyId = $request->input('therapy_id');
        $therapy = Therapy::find($therapyId);

        // Obtener las secuencias de la tabla therapy_gpio
        $sequences = TherapyGpio::where('therapy_id', $therapyId)
            ->join('gpios', 'therapy_gpio.gpio_id', '=', 'gpios.id')
            ->select('therapy_gpio.gpio_id', 'gpios.pin', 'therapy_gpio.inicio', 'therapy_gpio.duracion')
            ->get();

        // Formatear las secuencias para que coincidan con el formato que espera el script Python
        $formattedSequences = $sequences->map(function ($sequence) {
            return [
                'portName' => $sequence->pin, // El nombre del pin GPIO
                'startSeconds' => $sequence->inicio, // Momento de inicio en segundos
                'durationSeconds' => $sequence->duracion, // Duración en segundos
            ];
        });

        // Preparar los datos para el script Python
        $therapyData = [
            'name' => $therapy->name,
            'secuences' => $formattedSequences,
        ];

        // Ejecutar el script Python con los datos
        $command = "python3 python_scripts/doTherapy.py '" . json_encode($therapyData) . "'"; // Asegúrate de que la ruta sea correcta
        $output = shell_exec($command);

        // Crear el archivo de log manualmente usando PHP
        $logFilePath = storage_path('app/public/therapy_log.txt');
        $logContent = "Terapia: " . $therapy->name . "\nSecuencias: " . print_r($formattedSequences->toArray(), true) . "\nSalida del script Python: " . $output;

        // Guardar la salida en el archivo
        file_put_contents($logFilePath, $logContent);

        // Retornar la respuesta con el resultado
        return response()->json([
            'message' => 'Secuencia de GPIO enviada correctamente',
            'output' => $output,
        ]);
    }
}
