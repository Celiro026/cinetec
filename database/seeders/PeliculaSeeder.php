<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeliculaSeeder extends Seeder
{
    // Registra películas de prueba para CineTec.
    public function run(): void
    {
        $peliculas = [
            [
                'titulo' => 'Sin salida',
                'sinopsis' => 'Descripción temporal de prueba.',
                'genero' => 'Acción',
                'duracion' => 108,
                'clasificacion' => '14+',
            ],
            [
                'titulo' => 'Ozzy & Black Sabbath',
                'sinopsis' => 'Descripción temporal de prueba.',
                'genero' => 'Musical',
                'duracion' => 128,
                'clasificacion' => 'APT',
            ],
            [
                'titulo' => 'Stray Kids: En concierto',
                'sinopsis' => 'Descripción temporal de prueba.',
                'genero' => 'Musical',
                'duracion' => 115,
                'clasificacion' => 'APT',
            ],
        ];

        foreach ($peliculas as $pelicula) {
            DB::table('peliculas')->insert([
                'titulo' => $pelicula['titulo'],
                'sinopsis' => $pelicula['sinopsis'],
                'genero' => $pelicula['genero'],
                'duracion' => $pelicula['duracion'],
                'clasificacion' => $pelicula['clasificacion'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
