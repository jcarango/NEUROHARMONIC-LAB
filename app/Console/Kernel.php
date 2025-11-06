<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Definir tareas programadas.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Aquí puedes programar tareas automáticas si lo deseas
        // $schedule->command('start:servers')->everyMinute();
    }

    /**
     * Registrar comandos de la aplicación.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands'); // Asegúrate de cargar los comandos desde el directorio correcto

        // Incluye el archivo de rutas para comandos si existe
        if (file_exists(base_path('routes/console.php'))) {
            require base_path('routes/console.php');
        }
    }
}
