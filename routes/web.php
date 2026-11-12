<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompraController;

// Página principal de Laravel.
// La conservamos hasta integrar el inicio de CineTec.
Route::get('/', function () {
    return view('welcome');
});

// Ruta para mostrar la cartelera de CineTec.
// Llama al método cartelera() del CompraController.
Route::get('/cartelera', [CompraController::class, 'cartelera'])
    ->name('cartelera');

// Ruta con parámetro para identificar la película seleccionada
Route::get('/funciones/{pelicula}', [CompraController::class, 'funciones'])
    ->name('funciones');

// Ruta para mostrar la selección de asientos.
Route::get('/asientos', [CompraController::class, 'asientos'])
    ->name('asientos');
