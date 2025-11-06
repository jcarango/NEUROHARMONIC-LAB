<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class StartServers extends Command
{
    protected $signature = 'start:servers';
    protected $description = 'Inicia Laravel y el servidor Flask automáticamente';

    public function handle()
    {
        // Inicia el servidor Flask en segundo plano
        exec('python3 /python_scripts/app.py > /dev/null 2>&1 &');
        $this->info('Servidor Flask iniciado.');

        // Inicia el servidor Laravel
        $this->info('Iniciando servidor Laravel...');
        exec('php artisan serve');
        $this->info('Servidor Laravel iniciado.');

        return Command::SUCCESS;
    }
}
