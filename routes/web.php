
<?php
use App\Http\Controllers\Admin\PeliculaController;
use App\Http\Controllers\Admin\ProductoConfiteriaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompraController;

// =====================================
// PROCESO PRINCIPAL DE CINETEC
// LABORATORIO 09: RUTAS Y CONTROLADORES
// =====================================

// 1. HOME
// Muestra la página principal de CineTec.
Route::get('/', [CompraController::class, 'inicio'])
    ->name('inicio');


// 2. CARTELERA
// Muestra las películas registradas en MySQL.
Route::get('/cartelera', [CompraController::class, 'cartelera'])
    ->name('cartelera');


// 3. SELECCIONAR FUNCIÓN
// Muestra las funciones de la película seleccionada.
Route::get('/funciones/{pelicula}', [CompraController::class, 'funciones'])
    ->name('funciones');


// 4. SELECCIONAR ASIENTOS
// Muestra la distribución de asientos de la función.
Route::get('/asientos/{funcion}', [CompraController::class, 'asientos'])
    ->name('asientos');


// 5. CARRITO / RESUMEN DE COMPRA
// Muestra los asientos seleccionados y el importe total.
Route::get('/resumen', [CompraController::class, 'resumen'])
    ->name('resumen');


// 6. PAGO DE DEMOSTRACIÓN
// Permite elegir un método de pago de prueba.
Route::get('/pago', [CompraController::class, 'pago'])
    ->name('pago');



/*
|--------------------------------------------------------------------------
| 7. CONFIRMACIÓN DE COMPRA
|--------------------------------------------------------------------------
| Recibe los datos del formulario de pago.
| Actualmente corresponde a una demostración.
*/
Route::post('/confirmar', [CompraController::class, 'confirmar'])
    ->name('confirmar');


/*
|--------------------------------------------------------------------------
| 8. PÁGINAS INFORMATIVAS
|--------------------------------------------------------------------------
| Rutas correspondientes a las páginas del sitio.
*/
Route::view('/nosotros', 'nosotros')
    ->name('nosotros');

Route::view('/prueba-layout', 'prueba-layout');


/*
|--------------------------------------------------------------------------
| 9. ADMINISTRACIÓN
|--------------------------------------------------------------------------
| Rutas para administrar películas y productos de confitería.
| Se conservan las funcionalidades desarrolladas por el equipo.
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Administración de películas.
    Route::resource('peliculas', PeliculaController::class);

    // Administración de productos de confitería.
    Route::resource(
        'productos-confiteria',
        ProductoConfiteriaController::class
    )->parameters([
        'productos-confiteria' => 'productos_confiteria'
    ]);

});

