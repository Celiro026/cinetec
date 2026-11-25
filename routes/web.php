<?php

/*
|--------------------------------------------------------------------------
| CINETEC - RUTAS WEB
|--------------------------------------------------------------------------
|
| Laboratorio 08: Autenticación y roles con Spatie.
| Laboratorio 09: Rutas y controladores.
| Laboratorio 12: Modelos y relaciones Eloquent.
| Laboratorio 13: CRUD mediante Route::resource().
|
*/

// CONTROLADORES ADMINISTRATIVOS
use App\Http\Controllers\Admin\PeliculaController;
use App\Http\Controllers\Admin\ProductoConfiteriaController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\FuncionController;
use App\Http\Controllers\Admin\SalaController;

// CONTROLADOR DE COMPRA DE ENTRADAS
use App\Http\Controllers\CompraController;

// FACHADAS DE LARAVEL
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// CONTROLADOR DE PERFIL Y COMPRAS DEL CLIENTE
use App\Http\Controllers\ClienteController;
// CONTROLADOR DE PAGO
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ComprobanteController;
// CONTROLADOR DE CÓDIGO QR
use App\Http\Controllers\CodigoQrController;

/*
|--------------------------------------------------------------------------
| 1. RUTAS PÚBLICAS
|--------------------------------------------------------------------------
|
| No requieren iniciar sesión.
| El visitante puede explorar películas, funciones y asientos.
|
*/

// Página principal de CineTec.
Route::get('/', [CompraController::class, 'inicio'])
    ->name('inicio');

// Cartelera de películas.
Route::get('/cartelera', [CompraController::class, 'cartelera'])
    ->name('cartelera');

// Funciones disponibles de una película.
Route::get('/funciones/{pelicula}', [CompraController::class, 'funciones'])
    ->name('funciones');

// Seleccionar asientos de una función.
Route::get('/asientos/{funcion}', [CompraController::class, 'asientos'])
    ->name('asientos');

// Mostrar productos de confitería.
Route::get('/compra/confiteria', [CompraController::class, 'confiteria'])
    ->name('compra.confiteria');

// Guardar productos seleccionados.
Route::post('/compra/confiteria', [CompraController::class, 'guardarConfiteria'])
    ->name('compra.confiteria.guardar');

// Agregar productos desde el catálogo público.
Route::post('/confiteria/agregar', [CompraController::class, 'agregarConfiteria'])
    ->name('confiteria.agregar');

// Omitir confitería.
Route::post('/compra/confiteria/omitir', [CompraController::class, 'omitirConfiteria'])
    ->name('compra.confiteria.omitir');

// Resumen de compra.
Route::get('/resumen', [CompraController::class, 'resumen'])->name('resumen');

Route::get('/carrito', [CompraController::class, 'carrito'])->name('carrito');

// Actualizar cantidad de un producto del carrito.
Route::patch('/carrito/producto/{producto}', [CompraController::class, 'actualizarCantidadConfiteria'])
    ->name('carrito.actualizar');

// Eliminar un producto del carrito.
Route::delete('/carrito/producto/{producto}', [CompraController::class, 'eliminarConfiteria'])
    ->name('carrito.eliminar');

Route::post('/carrito/cancelar', [CompraController::class, 'cancelarCarrito'])
    ->name('carrito.cancelar');

// Página informativa Nosotros.
Route::view('/nosotros', 'nosotros')
    ->name('nosotros');

// Catálogo público de Confitería.
Route::get('/confiteria', [CompraController::class, 'catalogoConfiteria'])
    ->name('confiteria');


// Ruta de prueba del layout.
Route::view('/prueba-layout', 'prueba-layout');


/*
|--------------------------------------------------------------------------
| 2. RUTAS DEL PROCESO DE COMPRA
|--------------------------------------------------------------------------
|
| Solo usuarios autenticados pueden acceder al pago,
| confirmar una compra o consultar su comprobante.
|
*/


Route::middleware(['auth'])->group(function () {

    // Mostrar formulario de pago.
    Route::get('/pago', [PagoController::class, 'pago'])
        ->name('pago');

    // Confirmar y registrar compra.
    Route::post('/confirmar', [PagoController::class, 'confirmar'])
        ->name('confirmar');

    // Consultar comprobante de una compra registrada.
    Route::get('/comprobante/{compra}', [ComprobanteController::class, 'comprobante'])
        ->whereNumber('compra')
        ->name('comprobante');
});



/*
|--------------------------------------------------------------------------
| 3. RUTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
|
| Requieren:
| - Usuario autenticado.
| - Rol Administrador mediante Spatie Permission.
|
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:Administrador'])
    ->group(function () {

        /*
         * CRUD 1: PELÍCULAS
         */
        Route::resource(
            'peliculas',
            PeliculaController::class
        );

        /*
        * REABRIR UNA FUNCIÓN CANCELADA
        * Solo disponible para administradores.
        */
        Route::patch(
            'funciones/{funcion}/reactivar',
            [FuncionController::class, 'reactivar']
        )->name('funciones.reactivar');


    /*
         * CRUD 2: FUNCIONES
         *
         * Permite programar películas, salas,
         * fechas, horarios y precios de entradas.
         */

        Route::resource('funciones', FuncionController::class)
            ->parameters(['funciones' => 'funcion']);

        /*
         * CRUD COMPLEMENTARIO: USUARIOS
         *
         * Gestiona usuarios y roles.
         */
        Route::resource(
            'usuarios',
            UsuarioController::class
        );

        /*
         * REACTIVAR USUARIO
         *
         * Actualiza el campo estado a activo.
         */
        Route::patch(
            '/usuarios/{usuario}/activar',
            [UsuarioController::class, 'activar']
        )->name('usuarios.activar');


        /*
         * CRUD DE CONFITERÍA
         *
         * Administra los productos de confitería.
         */
        Route::resource(
            'productos-confiteria',
            ProductoConfiteriaController::class
        )->parameters([
            'productos-confiteria' => 'productos_confiteria',
        ]);

        /*
         * REACTIVAR PRODUCTO DE CONFITERÍA
         *
         * Permite activar nuevamente un producto
         * que tenga existencias disponibles.
         */
        Route::patch(
            '/productos-confiteria/{productos_confiteria}/activar',
            [ProductoConfiteriaController::class, 'activar']
        )->name('productos-confiteria.activar');

        /*
        * CRUD: SALAS
        */
        Route::resource('salas', SalaController::class);

        /*
        * REACTIVAR SALA
        */
        Route::patch(
            '/salas/{sala}/activar',
            [SalaController::class, 'activar']
        )->name('salas.activar');

    });


/*
|--------------------------------------------------------------------------
| 4. REDIRECCIÓN SEGÚN ROL
|--------------------------------------------------------------------------
|
| Administrador -> Panel de películas.
| Cliente       -> Cartelera.
|
*/

Route::middleware('auth')
    ->get('/panel', function () {

        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Administrador: ingresar al panel administrativo.
        if ($usuario->hasRole('Administrador')) {
            return redirect()
                ->route('admin.peliculas.index');
        }

        // Cliente: ingresar a la cartelera pública.
        return redirect()
            ->route('cartelera');
    })
    ->name('panel');
    

    // Perfil del cliente: requiere sesión iniciada
Route::middleware('auth')->group(function () {

    Route::get('/perfil', [ClienteController::class, 'perfil'])
        ->name('cliente.perfil');

    Route::get('/mis-compras', [ClienteController::class, 'compras'])
        ->name('cliente.compras');

});

// Ruta para generar códigos QR
Route::get('/codigo-qr/{referencia}', [CodigoQrController::class, 'generar'])
    ->name('codigo-qr.generar');
