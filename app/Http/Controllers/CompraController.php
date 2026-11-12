<?php

namespace App\Http\Controllers;

class CompraController extends Controller
{
// Muestra las películas de CineTec con datos temporales.
// Luego se consultarán desde la base de datos.
    public function cartelera()
    {
        $peliculas = [
            [
                'id' => 1,
                'titulo' => 'Sin salida',
                'genero' => 'Acción',
                'duracion' => '1 h 48 min',
                'clasificacion' => '14+'
            ],
            [   
                'id' => 2,
                'titulo' => 'Ozzy & Black Sabbath',
                'genero' => 'Musical',
                'duracion' => '2 h 08 min',
                'clasificacion' => 'APT'
            ],
            [
                'id' => 3,
                'titulo' => 'Stray Kids: En concierto',
                'genero' => 'Musical',
                'duracion' => '1 h 55 min',
                'clasificacion' => 'APT'
            ]
        ];

        // Enviamos las películas a la vista Blade.
        return view('compra.cartelera', compact('peliculas'));
        
    }
    // Muestra la página para seleccionar una función.
    // Recibe el ID de la película seleccionada.
    public function funciones(string $pelicula)
    {
        return view('compra.funciones', compact('pelicula'));
    }

    // Muestra la página de selección de asientos.
    public function asientos()
    {
        return view('compra.asientos');
    }

}
