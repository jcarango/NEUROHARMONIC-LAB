<?php

namespace App\Http\Controllers;

use App\Models\Therapy;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TherapyController extends Controller
{
    public function index()
    {
        $therapies = Therapy::all();
        return view('therapies.index', compact('therapies'));
    }

    public function playTherapy($id)
    {
        $therapy = Therapy::findOrFail($id);

        return response()->json([
            'audioUrl' => Storage::url($therapy->audio), // Obtiene la URL pública del archivo de audio
            'therapyName' => $therapy->name,
        ]);
    }

     public function executeTherapy($id)
    {
        // Obtener el registro de la terapia
        $therapy = Therapy::findOrFail($id);
        Log::info('Terapia encontrada:', ['therapy' => $therapy]);

        // Si tienes alguna lógica para la ejecución de la terapia:
        $audioUrl = $therapy->getAudioUrlAttribute();
        Log::debug('Ruta del archivo de audio:', ['audioUrl' => $audioUrl]);

        // Ejemplo de error (si algo falla)
        if (!$audioUrl) {
            Log::error('Error al obtener la ruta del archivo de audio.');
        }

        // Continúa con el resto de la lógica de la terapia...
    }
}
