<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Juan Arango',
            'email' => 'jcarango98@gmail.com',
            'password' => Hash::make('Albion21')
        ]);

        DB::table('gpios')->insert([
            'name' => 'Salida Uno',
            'pin_number' => '2',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Dos',
            'pin_number' => '3',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Tres',
            'pin_number' => '4',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Cuatro',
            'pin_number' => '14',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Cinco',
            'pin_number' => '15',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Seis',
            'pin_number' => '17',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Siete',
            'pin_number' => '18',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Ocho',
            'pin_number' => '27',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Nueve',
            'pin_number' => '22',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Diez',
            'pin_number' => '23',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Once',
            'pin_number' => '24',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Doce',
            'pin_number' => '10',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Trece',
            'pin_number' => '9',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Catorce',
            'pin_number' => '25',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Quince',
            'pin_number' => '11',
        ]);
        DB::table('gpios')->insert([
            'name' => 'Salida Diesiseis',
            'pin_number' => '8',
        ]);
        $this->call(WorldTableSeeder::class);
    }
}