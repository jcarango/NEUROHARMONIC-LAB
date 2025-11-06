<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\TherapyController;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// Ruta para listar todas las terapias
Route::get('/therapies', [TherapyController::class, 'index'])->name('therapies.index');

// Ruta para iniciar una terapia específica
Route::get('/play-therapy/{id}', [TherapyController::class, 'playTherapy'])
    ->name('therapies.play');

//Ruta ejecucion python
Route::post('/gpio-sequence', [GpioController::class, 'sendGpioSequence']);

Route::get('/therapies/{therapy}', [TherapyController::class, 'show'])
    ->name('therapies.show');

Route::post('/api/control-gpio', function (Request $request) {
    // Obtener la secuencia GPIO desde la solicitud
    $gpioSequence = $request->input('gpio_sequence');
    
    // Convertir la secuencia a JSON
    $gpioJson = json_encode($gpioSequence);

    // Ejecutar el script Python con la secuencia GPIO
    $command = "python3 /python_scripts/doTherapy.py '$gpioJson'";
    
    // Ejecutar el comando
    $output = shell_exec($command);

    // Retornar la respuesta
    return response()->json(['message' => 'GPIO control ejecutado', 'output' => $output]);
});


