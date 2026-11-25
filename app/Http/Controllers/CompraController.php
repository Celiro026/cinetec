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
    public function inicio(): View
    {
        $peliculas = Pelicula::activas()->orderBy('id', 'desc')->limit(3)->get();

        return view('compra.inicio', compact('peliculas'));
    }

        public function cartelera(Request $request): View
    {
        $buscar = $request->input('buscar');
        $genero = $request->input('genero');

        // Géneros de las películas activas, para llenar el selector
        $generos = Pelicula::activas()
            ->distinct()
            ->orderBy('genero')
            ->pluck('genero');

        $peliculas = Pelicula::activas()
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where('titulo', 'like', '%' . $buscar . '%');
            })
            ->when($genero, function ($consulta, $genero) {
                $consulta->where('genero', $genero);
            })
            ->get();

        return view('compra.cartelera', compact('peliculas', 'buscar', 'genero', 'generos'));
    }

    // Catálogo público de confitería
    public function catalogoConfiteria(Request $request): View
    {
        $buscar = $request->input('buscar');
        $categoria = $request->input('categoria');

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

        $categorias = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)
            ->select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        $cantidades = $request->session()->get('confiteria', []);
        $totalProductos = array_sum($cantidades);

        return view('confiteria', compact(
            'productos', 'categorias', 'buscar', 'categoria', 'cantidades', 'totalProductos'
        ));
    }

    public function agregarConfiteria(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => 'required|integer|exists:productos_confiteria,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = ProductoConfiteria::findOrFail($datos['producto_id']);

        if ($producto->estado !== 'activo' || $producto->stock <= 0) {
            return redirect()->route('confiteria')->with('error', 'Este producto no está disponible.');
        }

        $carrito = $request->session()->get('confiteria', []);
        $nuevaCantidad = (int) ($carrito[$producto->id] ?? 0) + (int) $datos['cantidad'];

        if ($nuevaCantidad > $producto->stock) {
            return redirect()->route('confiteria')->with('error', 'No hay suficiente stock disponible para esa cantidad.');
        }

        $carrito[$producto->id] = $nuevaCantidad;
        $request->session()->put('confiteria', $carrito);

        return redirect()->route('confiteria')->with('success', 'Producto agregado al carrito correctamente.');
    }

    public function actualizarCantidadConfiteria(Request $request, int $producto): RedirectResponse
    {
        $datos = $request->validate(['cantidad' => ['required', 'integer', 'min:1']]);
        $productoConfiteria = ProductoConfiteria::findOrFail($producto);

        if ($productoConfiteria->estado !== 'activo') {
            return redirect()->route('carrito')->with('error', 'Este producto ya no está disponible.');
        }

        if ($datos['cantidad'] > $productoConfiteria->stock) {
            return redirect()->route('carrito')->with('error', 'No hay suficiente stock disponible.');
        }

        $carrito = $request->session()->get('confiteria', []);
        if (!array_key_exists($productoConfiteria->id, $carrito)) {
            return redirect()->route('carrito')->with('error', 'El producto no se encuentra en tu carrito.');
        }

        $carrito[$productoConfiteria->id] = (int) $datos['cantidad'];
        $request->session()->put('confiteria', $carrito);

        return redirect()->route('carrito')->with('success', 'Cantidad actualizada correctamente.');
    }

    public function eliminarConfiteria(Request $request, int $producto): RedirectResponse
    {
        $carrito = $request->session()->get('confiteria', []);

        if (!array_key_exists($producto, $carrito)) {
            return redirect()->route('carrito')->with('error', 'El producto no se encuentra en tu carrito.');
        }

        unset($carrito[$producto]);
        $request->session()->put('confiteria', $carrito);

        return redirect()->route('carrito')->with('success', 'Producto eliminado del carrito correctamente.');
    }

    public function funciones(string $pelicula, Request $request): View|RedirectResponse
    {
        $pelicula = Pelicula::activas()->findOrFail($pelicula);
        $fechas = $pelicula->funciones()->orderBy('fecha')->pluck('fecha')->unique();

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

        return view('compra.funciones', compact('pelicula', 'fechas', 'fechaSeleccionada', 'funciones'));
    }

    // Consulta las butacas vendidas de la función; conserva el control de main.
    public function asientos(string $funcion): View
    {
        $funcion = Funcion::with(['pelicula', 'sala'])->findOrFail($funcion);

        $ocupados = DB::table('detalle_entradas')
            ->where('funcion_id', $funcion->id)
            ->whereIn('estado', ['vigente', 'usado'])
            ->pluck('asiento')
            ->toArray();

        return view('compra.asientos', compact('funcion', 'ocupados'));
    }

    // Paso de confitería dentro del flujo de compra de entradas
    public function confiteria(Request $request): View|RedirectResponse
    {
        $datos = $this->validarSeleccion($request);
        $funcion = Funcion::with(['pelicula', 'sala'])->findOrFail($datos['funcion_id']);
        $asientos = $datos['asientos'];

        $error = $this->verificarAsientos($funcion, $asientos);
        if ($error) {
            return redirect()->route('asientos', $funcion->id)->with('error', $error);
        }

        $productos = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        $cantidades = $request->session()->get('confiteria', []);

        return view('compra.confiteria', compact('funcion', 'asientos', 'productos', 'cantidades'));
    }

    public function guardarConfiteria(Request $request): RedirectResponse
    {
        $datos = $this->validarSeleccion($request);
        $funcion = Funcion::with('sala')->findOrFail($datos['funcion_id']);

        $error = $this->verificarAsientos($funcion, $datos['asientos']);
        if ($error) {
            return redirect()->route('asientos', $funcion->id)->with('error', $error);
        }

        $seleccion = $request->validate([
            'productos' => ['nullable', 'array'],
            'productos.*' => ['required', 'integer', 'min:0'],
        ]);

        $carrito = [];
        foreach (($seleccion['productos'] ?? []) as $productoId => $cantidad) {
            $cantidad = (int) $cantidad;
            if ($cantidad <= 0) {
                continue;
            }

            $producto = ProductoConfiteria::find($productoId);
            if (!$producto || $producto->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'productos' => 'Uno de los productos seleccionados ya no está disponible.',
                ]);
            }

            if ($cantidad > $producto->stock) {
                throw ValidationException::withMessages([
                    'productos' => "No hay suficiente stock de {$producto->nombre}.",
                ]);
            }

            $carrito[$producto->id] = $cantidad;
        }

        // La sesión guarda IDs y cantidades; los precios se consultan en BD.
        $request->session()->put('confiteria', $carrito);
        $request->session()->put('compra', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);

        return redirect()->route('resumen', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);
    }

    public function omitirConfiteria(Request $request): RedirectResponse
    {
        $datos = $this->validarSeleccion($request);

        // Se vacía la selección para esta compra, porque el usuario la omitió.
        $request->session()->forget('confiteria');
        $request->session()->put('compra', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);

        return redirect()->route('resumen', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);
    }

    public function carrito(Request $request): View
    {
        $carrito = $request->session()->get('confiteria', []);
        $productosConfiteria = $this->obtenerProductosCarrito($carrito);
        $totalConfiteria = round($productosConfiteria->sum('subtotal'), 2);

        $compraSesion = $request->session()->get('compra');
        $funcion = null;
        $asientos = [];
        $totalEntradas = 0;

        if ($compraSesion && !empty($compraSesion['funcion_id']) && !empty($compraSesion['asientos'])) {
            $funcion = Funcion::with(['pelicula', 'sala'])->find($compraSesion['funcion_id']);
            if ($funcion) {
                $asientos = $compraSesion['asientos'];
                $totalEntradas = round(count($asientos) * (float) $funcion->precio_entrada, 2);
            }
        }

        $total = round($totalEntradas + $totalConfiteria, 2);
        $carritoVacio = $productosConfiteria->isEmpty() && empty($asientos);

        return view('compra.carrito-vacio', compact(
            'productosConfiteria', 'totalConfiteria', 'funcion', 'asientos',
            'totalEntradas', 'total', 'carritoVacio'
        ));
    }

    public function resumen(Request $request): View|RedirectResponse
    {
        $datos = $this->validarSeleccion($request);
        $funcion = Funcion::with(['pelicula', 'sala'])->findOrFail($datos['funcion_id']);
        $asientos = $datos['asientos'];

        $request->session()->put('compra', [
            'funcion_id' => $funcion->id,
            'asientos' => $asientos,
        ]);

        $error = $this->verificarAsientos($funcion, $asientos);
        if ($error) {
            return redirect()->route('asientos', $funcion->id)->with('error', $error);
        }

        $cantidad = count($asientos);
        $totalEntradas = round($cantidad * (float) $funcion->precio_entrada, 2);

        $carrito = $request->session()->get('confiteria', []);
        $productosConfiteria = $this->obtenerProductosCarrito($carrito);
        $totalConfiteria = round($productosConfiteria->sum('subtotal'), 2);
        $total = round($totalEntradas + $totalConfiteria, 2);

        return view('compra.resumen', compact(
            'funcion', 'asientos', 'cantidad', 'totalEntradas',
            'productosConfiteria', 'totalConfiteria', 'total'
        ));
    }

    public function pago(Request $request): View|RedirectResponse
    {
        $this->verificarCuentaActiva($request);
        $datos = $this->validarSeleccion($request);
        $funcion = Funcion::with(['pelicula', 'sala'])->findOrFail($datos['funcion_id']);
        $asientos = $datos['asientos'];

        $error = $this->verificarAsientos($funcion, $asientos);
        if ($error) {
            return redirect()->route('asientos', $funcion->id)->with('error', $error);
        }

        $totalEntradas = round(count($asientos) * (float) $funcion->precio_entrada, 2);
        $carrito = $request->session()->get('confiteria', []);
        $productosConfiteria = $this->obtenerProductosCarrito($carrito);
        $totalConfiteria = round($productosConfiteria->sum('subtotal'), 2);
        $total = round($totalEntradas + $totalConfiteria, 2);
        $cliente = $request->user();

        return view('compra.pago', compact(
            'funcion', 'asientos', 'totalEntradas', 'productosConfiteria',
            'totalConfiteria', 'total', 'cliente'
        ));
    }

    public function confirmar(Request $request): RedirectResponse
    {
        $this->verificarCuentaActiva($request);

        $datos = $request->validate([
            'funcion_id' => ['required', 'integer', 'exists:funciones,id'],
            'asientos' => ['required', 'array', 'min:1'],
            'asientos.*' => ['required', 'string', 'distinct'],
            'metodo_pago' => ['required', 'in:yape,plin,tarjeta'],
        ]);

        $cliente = $request->user();
        $carrito = $request->session()->get('confiteria', []);

        $compraId = DB::transaction(function () use ($datos, $cliente, $carrito) {
            $funcion = Funcion::whereKey($datos['funcion_id'])->lockForUpdate()->firstOrFail();
            $funcion->load('sala');

            $error = $this->verificarAsientos($funcion, $datos['asientos']);
            if ($error) {
                throw ValidationException::withMessages(['asientos' => $error]);
            }

            $precioEntrada = (float) $funcion->precio_entrada;
            $totalEntradas = round(count($datos['asientos']) * $precioEntrada, 2);
            $totalConfiteria = 0;
            $detalles = [];

            $idsProductos = array_keys($carrito);
            sort($idsProductos);

            foreach ($idsProductos as $productoId) {
                $cantidad = (int) ($carrito[$productoId] ?? 0);
                if ($cantidad <= 0) {
                    continue;
                }

                $producto = ProductoConfiteria::whereKey($productoId)->lockForUpdate()->first();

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
                $subtotal = round($cantidad * $precioUnitario, 2);
                $totalConfiteria += $subtotal;

                $detalles[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotal,
                ];
            }

            $totalConfiteria = round($totalConfiteria, 2);
            $montoTotal = round($totalEntradas + $totalConfiteria, 2);
            $ahora = now();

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

        $request->session()->forget(['confiteria', 'compra']);

        return redirect()->route('comprobante', ['compra' => $compraId]);
    }

    public function comprobante(Request $request, int $compra): View
    {
        $this->verificarCuentaActiva($request);

        $registro = DB::table('compras')->where('id', $compra)->first();
        abort_unless($registro, 404);
        abort_unless((int) $registro->user_id === (int) $request->user()->id, 403);

        $entradas = DB::table('detalle_entradas')
            ->where('compra_id', $registro->id)
            ->orderBy('asiento')
            ->get();

        abort_if($entradas->isEmpty(), 404);

        $funcion = Funcion::with(['pelicula', 'sala'])->findOrFail($entradas->first()->funcion_id);

        $productosConfiteria = DB::table('detalle_confiteria')
            ->join('productos_confiteria', 'detalle_confiteria.producto_id', '=', 'productos_confiteria.id')
            ->where('detalle_confiteria.compra_id', $registro->id)
            ->select(
                'productos_confiteria.nombre',
                'detalle_confiteria.cantidad',
                'detalle_confiteria.precio_unitario',
                'detalle_confiteria.subtotal'
            )
            ->get();

        $cliente = $request->user();
        $numeroComprobante = 'B001-' . str_pad((string) $registro->id, 8, '0', STR_PAD_LEFT);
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
            'metodo',
            'entradas' // Envía los datos y códigos QR de cada entrada a Blade
        ));

    }

    private function obtenerProductosCarrito(array $carrito)
    {
        if (empty($carrito)) {
            return collect();
        }

        $productos = ProductoConfiteria::whereIn('id', array_keys($carrito))->get();

        return $productos->map(function ($producto) use ($carrito) {
            $cantidad = (int) ($carrito[$producto->id] ?? 0);
            $producto->cantidad_seleccionada = $cantidad;
            $producto->subtotal = round($cantidad * (float) $producto->precio, 2);
            return $producto;
        });
    }

    private function validarSeleccion(Request $request): array
    {
        return $request->validate([
            'funcion_id' => ['required', 'integer', 'exists:funciones,id'],
            'asientos' => ['required', 'array', 'min:1'],
            'asientos.*' => ['required', 'string', 'distinct'],
        ]);
    }

    private function verificarCuentaActiva(Request $request): void
    {
        abort_unless($request->user(), 401);
        abort_if($request->user()->estado !== 'activo', 403, 'La cuenta está inactiva.');
    }

    private function verificarAsientos(Funcion $funcion, array $asientos): ?string
    {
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
            // Considerar ocupados los asientos de entradas vigentes y utilizadas
            ->whereIn('estado', ['vigente', 'utilizada'])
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
