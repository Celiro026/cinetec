<?php

namespace App\Http\Controllers;

use App\Models\Funcion;
use App\Models\ProductoConfiteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PagoController extends Controller
{
    /**
     * Muestra la pantalla de pago.
     */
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

        // Referencias únicas para los pagos de demostración.
        $referenciaYape = 'YAPE-' . Str::uuid();
        $referenciaPlin = 'PLIN-' . Str::uuid();

        return view('compra.pago', compact(
            'funcion',
            'asientos',
            'totalEntradas',
            'productosConfiteria',
            'totalConfiteria',
            'total',
            'cliente',
            'referenciaYape',
            'referenciaPlin'
        ));
    }


    /**
     * Muestra la pantalla de pago exclusivo de confitería.
     */
    public function pagoConfiteria(Request $request): View|RedirectResponse
    {
        $this->verificarCuentaActiva($request);

        // Recuperar los productos almacenados en la sesión.
        $carrito = $request->session()->get('confiteria', []);

        // Obtener los productos y calcular sus subtotales.
        $productosConfiteria = $this->obtenerProductosCarrito($carrito);

        // Impedir continuar si el carrito está vacío.
        if ($productosConfiteria->isEmpty()) {
            return redirect()
                ->route('carrito')
                ->with('error', 'No tienes productos de confitería para pagar.');
        }

        // Comprobar disponibilidad y stock de cada producto.
        foreach ($productosConfiteria as $producto) {
            if (
                $producto->estado !== 'activo' ||
                $producto->stock < $producto->cantidad_seleccionada
            ) {
                return redirect()
                    ->route('carrito')
                    ->with('error', "El producto {$producto->nombre} ya no tiene stock suficiente.");
            }
        }

        // Calcular el total de la compra.
        $total = round($productosConfiteria->sum('subtotal'), 2);

        // Obtener los datos del cliente.
        $cliente = $request->user();

        // Generar referencias únicas para los pagos simulados.
        $referenciaYape = 'YAPE-' . Str::uuid();
        $referenciaPlin = 'PLIN-' . Str::uuid();

        // Mostrar la nueva pantalla de pago.
        return view('compra.pago-confiteria', compact(
            'productosConfiteria',
            'total',
            'cliente',
            'referenciaYape',
            'referenciaPlin'
        ));
    }


    /**
     * Registra la compra después de confirmar el pago simulado.
     */
    public function confirmar(Request $request): RedirectResponse
    {
        $this->verificarCuentaActiva($request);


        $metodoPago = $request->input('metodo_pago');

        // Reglas según el método de pago seleccionado.
        $reglasNumeroOperacion = match ($metodoPago) {
            'yape' => ['required', 'regex:/^\d{8}$/'],
            'plin' => ['required', 'regex:/^(?:\d{6}|\d{8})$/'],
            default => ['exclude'],
        };

        $datos = $request->validate([
            'funcion_id' => ['required', 'integer', 'exists:funciones,id'],
            'asientos' => ['required', 'array', 'min:1'],
            'asientos.*' => ['required', 'string', 'distinct'],
            'metodo_pago' => ['required', 'in:yape,plin,tarjeta'],

            // Número de operación según el método seleccionado.
            'numero_operacion' => $reglasNumeroOperacion,

            // Código de seguridad exclusivo de Yape.
            'codigo_seguridad' => [
                'exclude_unless:metodo_pago,yape',
                'required',
                'regex:/^\d{3}$/',
            ],
        ]);


        $cliente = $request->user();

        $carrito = $request->session()->get('confiteria', []);

        $compraId = DB::transaction(function () use ($datos, $cliente, $carrito) {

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
                    'asientos' => $error,
                ]);
            }

            $precioEntrada = (float) $funcion->precio_entrada;

            $totalEntradas = round(
                count($datos['asientos']) * $precioEntrada,
                2
            );

            $totalConfiteria = 0;

            $detalles = [];

            $idsProductos = array_keys($carrito);

            sort($idsProductos);

            foreach ($idsProductos as $productoId) {

                $cantidad = (int) ($carrito[$productoId] ?? 0);

                if ($cantidad <= 0) {
                    continue;
                }

                $producto = ProductoConfiteria::whereKey($productoId)
                    ->lockForUpdate()
                    ->first();

                if (!$producto || $producto->estado !== 'activo') {
                    throw ValidationException::withMessages([
                        'confiteria' => 'Uno de los productos ya no está disponible.',
                    ]);
                }

                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'confiteria' => "Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock}.",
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

            // Registrar cada entrada con su código QR único.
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

            // Registrar los productos y descontar el stock.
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

                $nuevoStock = $producto->stock - $detalle['cantidad'];

                $producto->stock = $nuevoStock;

                if ($nuevoStock === 0) {
                    $producto->estado = 'inactivo';
                }

                $producto->save();
            }

            return $id;
        }, 3);

        // Limpiar los datos de la compra de la sesión.
        $request->session()->forget(['confiteria', 'compra']);

        return redirect()->route('comprobante', [
            'compra' => $compraId,
        ]);
    }


    /**
     * Registra una compra exclusiva de productos de confitería.
     */
    public function confirmarConfiteria(Request $request): RedirectResponse
    {
        $this->verificarCuentaActiva($request);

        // Validar el método de pago y sus datos.
        $metodoPago = $request->input('metodo_pago');

        $reglasNumeroOperacion = match ($metodoPago) {
            'yape' => ['required', 'regex:/^\d{8}$/'],
            'plin' => ['required', 'regex:/^(?:\d{6}|\d{8})$/'],
            default => ['exclude'],
        };

        $datos = $request->validate([
            'metodo_pago' => ['required', 'in:yape,plin,tarjeta'],
            'numero_operacion' => $reglasNumeroOperacion,
            'codigo_seguridad' => [
                'exclude_unless:metodo_pago,yape',
                'required',
                'regex:/^\d{3}$/',
            ],
        ]);

        // Recuperar los productos del carrito.
        $carrito = $request->session()->get('confiteria', []);

        if (empty($carrito)) {
            return redirect()
                ->route('carrito')
                ->with('error', 'No tienes productos para registrar la compra.');
        }

        $cliente = $request->user();

        // Registrar la compra y sus productos en una transacción.
        $compraId = DB::transaction(function () use ($datos, $cliente, $carrito) {

            $totalConfiteria = 0;
            $detalles = [];

            $idsProductos = array_keys($carrito);
            sort($idsProductos);

            foreach ($idsProductos as $productoId) {

                $cantidad = (int) ($carrito[$productoId] ?? 0);

                if ($cantidad <= 0) {
                    continue;
                }

                $producto = ProductoConfiteria::whereKey($productoId)
                    ->lockForUpdate()
                    ->first();

                if (!$producto || $producto->estado !== 'activo') {
                    throw ValidationException::withMessages([
                        'confiteria' => 'Uno de los productos ya no está disponible.',
                    ]);
                }

                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'confiteria' => "Stock insuficiente para {$producto->nombre}.",
                    ]);
                }

                $precioUnitario = (float) $producto->precio;

                $subtotal = round($cantidad * $precioUnitario, 2);

                $totalConfiteria += $subtotal;

                $detalles[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($detalles)) {
                throw ValidationException::withMessages([
                    'confiteria' => 'No hay productos válidos para registrar.',
                ]);
            }

            $totalConfiteria = round($totalConfiteria, 2);
            $ahora = now();

            // Registrar la compra sin entradas de cine.
            $id = DB::table('compras')->insertGetId([
                'user_id' => $cliente->id,
                'metodo_pago' => $datos['metodo_pago'],
                'total_entradas' => 0,
                'total_confiteria' => $totalConfiteria,
                'monto_total' => $totalConfiteria,
                'estado' => 'pagada',
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);

            // Registrar los productos y actualizar el stock.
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

                $nuevoStock = $producto->stock - $detalle['cantidad'];

                $producto->stock = $nuevoStock;

                if ($nuevoStock === 0) {
                    $producto->estado = 'inactivo';
                }

                $producto->save();
            }

            return $id;
        }, 3);

        // Vaciar el carrito después de registrar correctamente la compra.
        $request->session()->forget(['confiteria', 'compra']);

        return redirect()->route('comprobante', [
            'compra' => $compraId,
        ]);
    }


    /**
     * Obtiene los productos seleccionados en la confitería.
     */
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

            $cantidad = (int) ($carrito[$producto->id] ?? 0);

            $producto->cantidad_seleccionada = $cantidad;

            $producto->subtotal = round(
                $cantidad * (float) $producto->precio,
                2
            );

            return $producto;
        });
    }

    /**
     * Valida la función y los asientos seleccionados.
     */
    private function validarSeleccion(Request $request): array
    {
        return $request->validate([
            'funcion_id' => ['required', 'integer', 'exists:funciones,id'],
            'asientos' => ['required', 'array', 'min:1'],
            'asientos.*' => ['required', 'string', 'distinct'],
        ]);
    }

    /**
     * Comprueba que el usuario tenga una cuenta activa.
     */
    private function verificarCuentaActiva(Request $request): void
    {
        abort_unless($request->user(), 401);

        abort_if(
            $request->user()->estado !== 'activo',
            403,
            'La cuenta está inactiva.'
        );
    }

    /**
     * Verifica que los asientos pertenezcan a la sala
     * y que todavía no hayan sido comprados.
     */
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

        $yaOcupados = DB::table('detalle_entradas')
            ->where('funcion_id', $funcion->id)
            ->whereIn('estado', ['vigente', 'usado'])
            ->whereIn('asiento', $asientos)
            ->pluck('asiento')
            ->toArray();

        if (!empty($yaOcupados)) {

            $lista = implode(', ', $yaOcupados);

            return "Los siguientes asientos ya fueron comprados: {$lista}. Por favor selecciona otros.";
        }

        return null;
    }
}
