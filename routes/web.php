
<?php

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


// 7. CONFIRMACIÓN DE DEMOSTRACIÓN
// Recibe los datos del formulario de pago.
// Todavía no registra compras ni procesa pagos reales.
Route::post('/confirmar', [CompraController::class, 'confirmar'])
    ->name('confirmar');
