<?php

use App\Http\Controllers\Admin\PeliculaController;
use App\Http\Controllers\Admin\ProductoConfiteriaController;
use App\Http\Controllers\CompraController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ZONA PUBLICA: proceso principal de CineTec (rutas de Piero)
|--------------------------------------------------------------------------
*/

// 1. Home
Route::get('/', [CompraController::class, 'inicio'])
    ->name('inicio');

// 2. Cartelera
Route::get('/cartelera', [CompraController::class, 'cartelera'])
    ->name('cartelera');

// 3. Seleccionar funcion
Route::get('/funciones/{pelicula}', [CompraController::class, 'funciones'])
    ->name('funciones');

// 4. Seleccionar asientos
Route::get('/asientos/{funcion}', [CompraController::class, 'asientos'])
    ->name('asientos');

// 5. Carrito / resumen de compra
Route::get('/resumen', [CompraController::class, 'resumen'])
    ->name('resumen');

// 6. Pago de demostracion
Route::get('/pago', [CompraController::class, 'pago'])
    ->name('pago');

// 7. Confirmacion de compra
Route::post('/confirmar', [CompraController::class, 'confirmar'])
    ->name('confirmar');

// 8. Paginas informativas
Route::view('/nosotros', 'nosotros')
    ->name('nosotros');

Route::view('/prueba-layout', 'prueba-layout');

/*
|--------------------------------------------------------------------------
| ZONA ADMIN: solo con sesion iniciada y rol Administrador (rutas de Angel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Administracion de peliculas
        Route::resource('peliculas', PeliculaController::class);

        // Administracion de productos de confiteria
        Route::resource('productos-confiteria', ProductoConfiteriaController::class)
            ->parameters(['productos-confiteria' => 'productos_confiteria']);
    });



/*
|--------------------------------------------------------------------------
| REDIRECCIÓN SEGÚN ROL
|--------------------------------------------------------------------------
| Laboratorio 09: rutas
| Laboratorio 12: modelo User y roles
*/

// Solo los usuarios autenticados pueden acceder.
Route::middleware('auth')->get('/panel', function () {

    // Obtener el usuario que inició sesión.
    /** @var \App\Models\User $usuario */
    $usuario = \Illuminate\Support\Facades\Auth::user();

    // El administrador entra al CRUD de películas.
    if ($usuario->hasRole('Administrador')) {
        return redirect()->route('admin.peliculas.index');
    }

    // El cliente entra a la cartelera.
    return redirect()->route('cartelera');

})->name('panel');
