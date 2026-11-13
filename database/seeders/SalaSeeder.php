<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalaSeeder extends Seeder
{
    // Registra las tres salas de CineTec.
    public function run(): void
    {
        $salas = [
            [
                'nombre_sala' => 'Sala 1',
                'tipo_sala' => '2D',
                'filas' => 6,
                'columnas' => 8,
                'capacidad' => 48,
            ],
            [
                'nombre_sala' => 'Sala 2',
                'tipo_sala' => '3D',
                'filas' => 5,
                'columnas' => 8,
                'capacidad' => 40,
            ],
            [
                'nombre_sala' => 'Sala 3',
                'tipo_sala' => 'VIP',
                'filas' => 4,
                'columnas' => 4,
                'capacidad' => 16,
            ],
        ];

        foreach ($salas as $sala) {
            DB::table('salas')->insert([
                'nombre_sala' => $sala['nombre_sala'],
                'tipo_sala' => $sala['tipo_sala'],
                'filas' => $sala['filas'],
                'columnas' => $sala['columnas'],
                'capacidad' => $sala['capacidad'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
