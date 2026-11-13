<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FuncionSeeder extends Seeder
{
    public function run(): void
    {
        // Obtenemos los ID según los títulos y nombres.
        $peliculas = DB::table('peliculas')->pluck('id', 'titulo');
        $salas = DB::table('salas')->pluck('id', 'nombre_sala');

        // Funciones de prueba para CineTec.
        $funciones = [
            [
                'pelicula' => 'Sin salida',
                'sala' => 'Sala 1',
                'fecha' => '2026-11-14',
                'hora_inicio' => '15:00',
                'precio_entrada' => 18.00,
            ],
            [
                'pelicula' => 'Ozzy & Black Sabbath',
                'sala' => 'Sala 2',
                'fecha' => '2026-11-14',
                'hora_inicio' => '18:00',
                'precio_entrada' => 22.00,
            ],
            [
                'pelicula' => 'Stray Kids: En concierto',
                'sala' => 'Sala 3',
                'fecha' => '2026-11-14',
                'hora_inicio' => '20:00',
                'precio_entrada' => 30.00,
            ],
        ];

        foreach ($funciones as $funcion) {
            DB::table('funciones')->insert([
                'pelicula_id' => $peliculas[$funcion['pelicula']],
                'sala_id' => $salas[$funcion['sala']],
                'fecha' => $funcion['fecha'],
                'hora_inicio' => $funcion['hora_inicio'],
                'precio_entrada' => $funcion['precio_entrada'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
