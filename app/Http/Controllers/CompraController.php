<?php

namespace App\Http\Controllers;

use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\ProductoConfiteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CompraController extends Controller
{
    // =====================================================
    // 1. INICIO
    // =====================================================

    public function inicio(): View
    {
        $peliculas = Pelicula::orderBy('id', 'desc')
            ->limit(3)
            ->get();

        return view('compra.inicio', compact('peliculas'));
    }


    // =====================================================
    // 2. CARTELERA
    // =====================================================

    public function cartelera(Request $request): View
    {
        $buscar = $request->input('buscar');

        $peliculas = Pelicula::when($buscar, function ($consulta, $buscar) {
            $consulta->where('titulo', 'like', '%' . $buscar . '%');
        })->get();

        return view('compra.cartelera', compact('peliculas', 'buscar'));
    }

    // =====================================================
    // CATÁLOGO PÚBLICO DE CONFITERÍA
    // =====================================================

    public function catalogoConfiteria(Request $request): View
    {
        $buscar = $request->input('buscar');
        $categoria = $request->input('categoria');

        // Obtener productos activos y con stock disponible.
        $productos = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)

            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where('nombre', 'like', '%' . $buscar . '%');
            })

            ->when($categoria, function ($consulta, $categoria) {
                $consulta->where('categoria', $categoria);
            })

            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        // Obtener las categorías disponibles.
        $categorias = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)
            ->select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        // Recuperar las cantidades guardadas en el carrito.
        $cantidades = $request->session()->get('confiteria', []);

        // Calcular cuántos productos hay en el carrito.
        $totalProductos = array_sum($cantidades);

        return view('confiteria', compact(
            'productos',
            'categorias',
            'buscar',
            'categoria',
            'cantidades',
            'totalProductos'
        ));
    }


    // =====================================================
    // AGREGAR PRODUCTOS AL CARRITO DESDE EL CATÁLOGO
    // =====================================================

    public function agregarConfiteria(Request $request): RedirectResponse
    {
        // Validar los datos recibidos.
        $datos = $request->validate([
            'producto_id' => 'required|integer|exists:productos_confiteria,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        // Buscar el producto seleccionado.
        $producto = ProductoConfiteria::findOrFail($datos['producto_id']);

        // Verificar que el producto esté activo.
        if ($producto->estado !== 'activo') {
            return redirect()->route('confiteria')
                ->with('error', 'Este producto no está disponible.');
        }

        // Recuperar el carrito actual de la sesión.
        $carrito = $request->session()->get('confiteria', []);

        // Obtener la cantidad que ya tenía seleccionada.
        $cantidadActual = $carrito[$producto->id] ?? 0;

        // Sumar la nueva cantidad.
        $nuevaCantidad = $cantidadActual + $datos['cantidad'];

        // Verificar que no se supere el stock disponible.
        if ($nuevaCantidad > $producto->stock) {
            return redirect()->route('confiteria')
                ->with('error', 'No hay suficiente stock disponible para esa cantidad.');
        }

        // Guardar la nueva cantidad en el carrito.
        $carrito[$producto->id] = $nuevaCantidad;

        $request->session()->put('confiteria', $carrito);

        // Regresar al catálogo con un mensaje.
        return redirect()->route('confiteria')
            ->with('success', 'Producto agregado al carrito correctamente.');
    }


    // =====================================================
    // ACTUALIZAR CANTIDAD DE PRODUCTOS DEL CARRITO
    // =====================================================

    public function actualizarCantidadConfiteria(
        Request $request,
        int $producto
    ): RedirectResponse {

        // Validar la cantidad recibida.
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        // Buscar el producto.
        $productoConfiteria = ProductoConfiteria::findOrFail($producto);

        // Verificar que esté disponible.
        if ($productoConfiteria->estado !== 'activo') {
            return redirect()->route('carrito')
                ->with('error', 'Este producto ya no está disponible.');
        }

        // Verificar que no supere el stock.
        if ($datos['cantidad'] > $productoConfiteria->stock) {
            return redirect()->route('carrito')
                ->with('error', 'No hay suficiente stock disponible.');
        }

        // Recuperar el carrito.
        $carrito = $request->session()->get('confiteria', []);

        // Comprobar que el producto esté en el carrito.
        if (!array_key_exists($productoConfiteria->id, $carrito)) {
            return redirect()->route('carrito')
                ->with('error', 'El producto no se encuentra en tu carrito.');
        }

        // Actualizar la cantidad.
        $carrito[$productoConfiteria->id] = (int) $datos['cantidad'];

        $request->session()->put('confiteria', $carrito);

        return redirect()->route('carrito')
            ->with('success', 'Cantidad actualizada correctamente.');
    }



    // =====================================================
    // ELIMINAR PRODUCTO DEL CARRITO
    // =====================================================

    public function eliminarConfiteria(
        Request $request,
        int $producto
    ): RedirectResponse {

        // Recuperar el carrito actual.
        $carrito = $request->session()->get('confiteria', []);

        // Comprobar si el producto está seleccionado.
        if (!array_key_exists($producto, $carrito)) {
            return redirect()->route('carrito')
                ->with('error', 'El producto no se encuentra en tu carrito.');
        }

        // Eliminar únicamente el producto seleccionado.
        unset($carrito[$producto]);

        // Guardar los productos restantes.
        $request->session()->put('confiteria', $carrito);

        return redirect()->route('carrito')
            ->with('success', 'Producto eliminado del carrito correctamente.');
    }


    // =====================================================
    // 3. FUNCIONES
    // =====================================================

    public function funciones(string $pelicula, Request $request)
    {
        $pelicula = Pelicula::findOrFail($pelicula);

        $fechas = $pelicula->funciones()
            ->orderBy('fecha')
            ->pluck('fecha')
            ->unique();

        $fechaSeleccionada = $request->input('fecha') ?: $fechas->first();

        $funciones = $pelicula->funciones()
            ->where('fecha', $fechaSeleccionada)
            ->orderBy('hora_inicio')
            ->get();

        $funcionId = $request->input('funcion_id');

        if ($funcionId) {
            foreach ($funciones as $funcion) {
                if ($funcion->id == $funcionId) {
                    return redirect()->route('asientos', $funcion->id);
                }
            }

            return redirect()->route('funciones', [
                'pelicula' => $pelicula->id,
                'fecha' => $fechaSeleccionada,
            ])->with('error', 'Selecciona un horario válido.');
        }

        return view('compra.funciones', compact(
            'pelicula',
            'fechas',
            'fechaSeleccionada',
            'funciones'
        ));
    }


    // =====================================================
    // 4. ASIENTOS
    // =====================================================

    public function asientos(string $funcion): View
    {
        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($funcion);

        // Durante las pruebas se mantienen todos disponibles.
        $ocupados = [];

        return view('compra.asientos', compact('funcion', 'ocupados'));
    }


    // =====================================================
    // 5. CONFITERÍA
    // =====================================================

    public function confiteria(Request $request): View|RedirectResponse
    {
        $datos = $this->validarSeleccion($request);

        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($datos['funcion_id']);

        $asientos = $datos['asientos'];

        $error = $this->verificarAsientos($funcion, $asientos);

        if ($error) {
            return redirect()
                ->route('asientos', $funcion->id)
                ->with('error', $error);
        }

        // Mostrar productos activos y con stock disponible.
        $productos = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        // Recuperar cantidades seleccionadas anteriormente.
        $cantidades = $request->session()->get('confiteria', []);

        return view('compra.confiteria', compact(
            'funcion',
            'asientos',
            'productos',
            'cantidades'
        ));
    }


    // =====================================================
    // 6. GUARDAR PRODUCTOS DE CONFITERÍA EN LA SESIÓN
    // =====================================================

    public function guardarConfiteria(Request $request): RedirectResponse
    {
        $datos = $this->validarSeleccion($request);

        $funcion = Funcion::findOrFail($datos['funcion_id']);

        $error = $this->verificarAsientos($funcion, $datos['asientos']);

        if ($error) {
            return redirect()
                ->route('asientos', $funcion->id)
                ->with('error', $error);
        }

        $seleccion = $request->validate([
            'productos' => ['nullable', 'array'],
            'productos.*' => ['required', 'integer', 'min:0'],
        ]);

        $carrito = [];

        foreach (($seleccion['productos'] ?? []) as $productoId => $cantidad) {

            if ($cantidad <= 0) {
                continue;
            }

            $producto = ProductoConfiteria::find($productoId);

            if (!$producto || $producto->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'productos' => 'Uno de los productos seleccionados ya no está disponible.'
                ]);
            }

            if ($cantidad > $producto->stock) {
                throw ValidationException::withMessages([
                    'productos' => "No hay suficiente stock de {$producto->nombre}."
                ]);
            }

            $carrito[$producto->id] = (int) $cantidad;
        }

        // Guardar solamente identificadores y cantidades.
        // Los precios siempre se consultarán desde MySQL.
        $request->session()->put('confiteria', $carrito);

        // Guardar la selección de la compra en la sesión.
        $request->session()->put('compra', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);

        return redirect()->route('resumen', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);
    }


    // =====================================================
    // 7. OMITIR CONFITERÍA
    // =====================================================

    public function omitirConfiteria(Request $request): RedirectResponse
    {
        $datos = $this->validarSeleccion($request);

        $request->session()->forget('confiteria');

        // Guardar la selección de la compra en la sesión.
        $request->session()->put('compra', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);

        return redirect()->route('resumen', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);
    }

    // =====================================================
    // MÉTODO PARA ACCEDER AL CARRITO DESDE EL ENCABEZADO
    // =====================================================


    public function carrito(Request $request): View
    {
        // Recuperar los productos de confitería.
        $carrito = $request->session()->get('confiteria', []);

        // Obtener los productos y calcular sus subtotales.
        $productosConfiteria = $this->obtenerProductosCarrito($carrito);

        $totalConfiteria = round(
            $productosConfiteria->sum('subtotal'),
            2
        );

        // Recuperar la selección de entradas.
        $compra = $request->session()->get('compra');

        $funcion = null;
        $asientos = [];
        $totalEntradas = 0;

        // Si existen entradas seleccionadas, recuperar sus datos.
        if ($compra && !empty($compra['funcion_id']) && !empty($compra['asientos'])) {

            $funcion = Funcion::with(['pelicula', 'sala'])
                ->find($compra['funcion_id']);

            if ($funcion) {
                $asientos = $compra['asientos'];

                $totalEntradas = round(
                    count($asientos) * (float) $funcion->precio_entrada,
                    2
                );
            }
        }

        // Calcular el total general.
        $total = round($totalEntradas + $totalConfiteria, 2);

        // Determinar si el carrito está vacío.
        $carritoVacio = $productosConfiteria->isEmpty()
            && empty($asientos);

        return view('compra.carrito-vacio', compact(
            'productosConfiteria',
            'totalConfiteria',
            'funcion',
            'asientos',
            'totalEntradas',
            'total',
            'carritoVacio'
        ));
    }



    // =====================================================
    // 8. RESUMEN DE COMPRA
    // =====================================================

    public function resumen(Request $request): View|RedirectResponse
    {
        $datos = $this->validarSeleccion($request);

        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($datos['funcion_id']);

        $asientos = $datos['asientos'];

        // Guardar la selección de la compra en la sesión.
        $request->session()->put('compra', [
            'funcion_id' => $funcion->id,
            'asientos' => $asientos,
        ]);

        $error = $this->verificarAsientos($funcion, $asientos);

        if ($error) {
            return redirect()
                ->route('asientos', $funcion->id)
                ->with('error', $error);
        }

        $cantidad = count($asientos);

        // Total de entradas.
        $totalEntradas = round(
            $cantidad * (float) $funcion->precio_entrada,
            2
        );

        // Recuperar productos de la sesión.
        $carrito = $request->session()->get('confiteria', []);

        $productosConfiteria = $this->obtenerProductosCarrito($carrito);

        $totalConfiteria = round(
            $productosConfiteria->sum('subtotal'),
            2
        );

        $total = round($totalEntradas + $totalConfiteria, 2);

        return view('compra.resumen', compact(
            'funcion',
            'asientos',
            'cantidad',
            'totalEntradas',
            'productosConfiteria',
            'totalConfiteria',
            'total'
        ));
    }


    // =====================================================
    // 9. PAGO
    // =====================================================

    public function pago(Request $request): View|RedirectResponse
    {
        $this->verificarCuentaActiva($request);

        $datos = $this->validarSeleccion($request);

        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($datos['funcion_id']);

        $asientos = $datos['asientos'];

        $error = $this->verificarAsientos($funcion, $asientos);

        if ($error) {
            return redirect()
                ->route('asientos', $funcion->id)
                ->with('error', $error);
        }

        $totalEntradas = round(
            count($asientos) * (float) $funcion->precio_entrada,
            2
        );

        $carrito = $request->session()->get('confiteria', []);

        $productosConfiteria = $this->obtenerProductosCarrito($carrito);

        $totalConfiteria = round(
            $productosConfiteria->sum('subtotal'),
            2
        );

        $total = round($totalEntradas + $totalConfiteria, 2);

        $cliente = $request->user();

        return view('compra.pago', compact(
            'funcion',
            'asientos',
            'totalEntradas',
            'productosConfiteria',
            'totalConfiteria',
            'total',
            'cliente'
        ));
    }


    // =====================================================
    // 10. CONFIRMAR COMPRA
    // =====================================================

    public function confirmar(Request $request): RedirectResponse
    {
        $this->verificarCuentaActiva($request);

        $datos = $request->validate([
            'funcion_id' => [
                'required',
                'integer',
                'exists:funciones,id'
            ],

            'asientos' => [
                'required',
                'array',
                'min:1'
            ],

            'asientos.*' => [
                'required',
                'string',
                'distinct'
            ],

            'metodo_pago' => [
                'required',
                'in:yape,plin,tarjeta'
            ],
        ]);

        $cliente = $request->user();

        // Copiar el carrito antes de iniciar la transacción.
        $carrito = $request->session()->get('confiteria', []);

        $compraId = DB::transaction(function () use (
            $datos,
            $cliente,
            $carrito
        ) {

            // Bloquear la función durante la confirmación.
            $funcion = Funcion::whereKey($datos['funcion_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $funcion->load('sala');

            $error = $this->verificarAsientos(
                $funcion,
                $datos['asientos']
            );

            if ($error) {
                throw ValidationException::withMessages([
                    'asientos' => $error
                ]);
            }

            $precioEntrada = (float) $funcion->precio_entrada;

            $totalEntradas = round(
                count($datos['asientos']) * $precioEntrada,
                2
            );

            $totalConfiteria = 0;

            $detalles = [];

            // Bloquear productos y verificar el stock actualizado.
            $idsProductos = array_keys($carrito);
            sort($idsProductos);

            foreach ($idsProductos as $productoId) {

                $cantidad = (int) $carrito[$productoId];

                if ($cantidad <= 0) {
                    continue;
                }

                $producto = ProductoConfiteria::whereKey($productoId)
                    ->lockForUpdate()
                    ->first();

                if (!$producto || $producto->estado !== 'activo') {
                    throw ValidationException::withMessages([
                        'confiteria' => 'Uno de los productos ya no está disponible.'
                    ]);
                }

                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'confiteria' => "Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock}."
                    ]);
                }

                $precioUnitario = (float) $producto->precio;

                $subtotal = round(
                    $cantidad * $precioUnitario,
                    2
                );

                $totalConfiteria += $subtotal;

                $detalles[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotal,
                ];
            }

            $totalConfiteria = round($totalConfiteria, 2);

            $montoTotal = round(
                $totalEntradas + $totalConfiteria,
                2
            );

            $ahora = now();

            // Registrar la compra.
            $id = DB::table('compras')->insertGetId([
                'user_id' => $cliente->id,
                'metodo_pago' => $datos['metodo_pago'],
                'total_entradas' => $totalEntradas,
                'total_confiteria' => $totalConfiteria,
                'monto_total' => $montoTotal,
                'estado' => 'pagada',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);

            // Registrar las entradas.
            foreach ($datos['asientos'] as $asiento) {

                DB::table('detalle_entradas')->insert([
                    'compra_id' => $id,
                    'funcion_id' => $funcion->id,
                    'asiento' => $asiento,
                    'precio_unitario' => $precioEntrada,
                    'qr_codigo' => (string) Str::uuid(),
                    'estado' => 'vigente',
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
            }

            // Registrar productos y descontar inventario.
            foreach ($detalles as $detalle) {

                $producto = $detalle['producto'];

                DB::table('detalle_confiteria')->insert([
                    'compra_id' => $id,
                    'producto_id' => $producto->id,
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                    'subtotal' => $detalle['subtotal'],
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);

                // Descontar el stock.
                $nuevoStock = $producto->stock - $detalle['cantidad'];

                $producto->stock = $nuevoStock;

                // Si se agota, desactivar el producto.
                if ($nuevoStock == 0) {
                    $producto->estado = 'inactivo';
                }

                $producto->save();
            }

            return $id;
        }, 3);

        // Vaciar el carrito solamente después de confirmar la compra.
        $request->session()->forget('confiteria');

        return redirect()->route('comprobante', [
            'compra' => $compraId
        ]);
    }


    // =====================================================
    // 11. COMPROBANTE
    // =====================================================

    public function comprobante(Request $request, int $compra): View
    {
        $this->verificarCuentaActiva($request);

        $registro = DB::table('compras')
            ->where('id', $compra)
            ->first();

        abort_unless($registro, 404);

        abort_unless(
            (int) $registro->user_id === (int) $request->user()->id,
            403
        );

        $entradas = DB::table('detalle_entradas')
            ->where('compra_id', $registro->id)
            ->orderBy('asiento')
            ->get();

        abort_if($entradas->isEmpty(), 404);

        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($entradas->first()->funcion_id);

        // Obtener los productos comprados.
        $productosConfiteria = DB::table('detalle_confiteria')
            ->join(
                'productos_confiteria',
                'detalle_confiteria.producto_id',
                '=',
                'productos_confiteria.id'
            )
            ->where('detalle_confiteria.compra_id', $registro->id)
            ->select(
                'productos_confiteria.nombre',
                'detalle_confiteria.cantidad',
                'detalle_confiteria.precio_unitario',
                'detalle_confiteria.subtotal'
            )
            ->get();

        $cliente = $request->user();

        $numeroComprobante = 'B001-' .
            str_pad((string) $registro->id, 8, '0', STR_PAD_LEFT);

        $asientos = $entradas->pluck('asiento')->all();

        $total = (float) $registro->monto_total;

        $metodo = $registro->metodo_pago;

        $compra = $registro;

        return view('compra.comprobante', compact(
            'cliente',
            'compra',
            'numeroComprobante',
            'funcion',
            'asientos',
            'productosConfiteria',
            'total',
            'metodo'
        ));
    }


    // =====================================================
    // 12. OBTENER PRODUCTOS DEL CARRITO
    // =====================================================

    private function obtenerProductosCarrito(array $carrito)
    {
        if (empty($carrito)) {
            return collect();
        }

        $productos = ProductoConfiteria::whereIn(
            'id',
            array_keys($carrito)
        )->get();

        return $productos->map(function ($producto) use ($carrito) {

            $cantidad = (int) $carrito[$producto->id];

            $producto->cantidad_seleccionada = $cantidad;

            $producto->subtotal = round(
                $cantidad * (float) $producto->precio,
                2
            );

            return $producto;
        });
    }


    // =====================================================
    // 13. VALIDAR SELECCIÓN DE FUNCIÓN Y ASIENTOS
    // =====================================================

    private function validarSeleccion(Request $request): array
    {
        return $request->validate([
            'funcion_id' => [
                'required',
                'integer',
                'exists:funciones,id'
            ],

            'asientos' => [
                'required',
                'array',
                'min:1'
            ],

            'asientos.*' => [
                'required',
                'string',
                'distinct'
            ],
        ]);
    }


    // =====================================================
    // 14. VERIFICAR CUENTA ACTIVA
    // =====================================================

    private function verificarCuentaActiva(Request $request): void
    {
        abort_unless($request->user(), 401);

        abort_if(
            $request->user()->estado !== 'activo',
            403,
            'La cuenta está inactiva.'
        );
    }


    // =====================================================
    // 15. VERIFICAR ASIENTOS
    // =====================================================

    private function verificarAsientos(
        Funcion $funcion,
        array $asientos
    ): ?string {

        $filas = ['A', 'B', 'C', 'D', 'E', 'F'];

        $columnas = [1, 2, 3, 4, 5, 6, 7, 8];

        $validos = [];

        foreach ($filas as $indice => $fila) {

            if ($indice < $funcion->sala->filas) {

                foreach ($columnas as $columna) {

                    if ($columna <= $funcion->sala->columnas) {
                        $validos[] = $fila . $columna;
                    }
                }
            }
        }

        foreach ($asientos as $asiento) {

            if (!in_array($asiento, $validos, true)) {
                return 'Hay un asiento que no pertenece a esta sala.';
            }
        }

        // La comprobación de asientos ocupados sigue desactivada
        // temporalmente para las pruebas del proyecto.

        return null;
    }
}
