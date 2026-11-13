<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PeliculaController;
use App\Http\Controllers\Admin\ProductoConfiteriaController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/prueba-layout', 'prueba-layout');
   // Rutas para administrar películas y confitería
Route::middleware(['auth', 'role:Administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('peliculas', PeliculaController::class);

        Route::resource('productos-confiteria', ProductoConfiteriaController::class)
            ->parameters(['productos-confiteria' => 'productos_confiteria']);

    });