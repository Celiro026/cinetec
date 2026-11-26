<?php

namespace App\Http\Controllers;

use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\ProductoConfiteria;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
- Controlador encargado del proceso de compra.
- Funcionalidades:
- - Mostrar la página de inicio.
- - Consultar la cartelera.
- - Mostrar el catálogo de confitería.
- - Agregar, actualizar y eliminar productos del carrito.
- - Seleccionar funciones y asientos.
- - Validar la disponibilidad de asientos.
- - Gestionar la confitería durante la compra de entradas.
- - Calcular los importes y mostrar el resumen.
 */
class CompraController extends Controller
{
    /**
- Muestra la página principal de CineTec.
     *
- Obtiene las tres películas activas más recientes
- para presentarlas en la página de inicio.
     */
    public function inicio(): View
    {
        // Consultar únicamente películas activas.
        // Ordenar por ID descendente y limitar a tres resultados.
        $peliculas = Pelicula::query()
            ->where('estado', 'activa')
            ->orderBy('id', 'desc')
            ->limit(3)
            ->get();

        // Enviar las películas a la vista de inicio.
        return view('compra.inicio', compact('peliculas'));
    }

    /**
- Muestra la cartelera de películas disponibles.
     *
- Permite filtrar las películas por nombre y género.
     */

    public function cartelera(Request $request): View
    {
        // Obtener los filtros enviados desde el formulario.
        $buscar = $request->input('buscar');
        $genero = $request->input('genero');

        // Obtener los géneros disponibles de películas activas.
        // distinct evita repetir géneros en el selector.
        $generos = Pelicula::query()
            ->where('estado', 'activa')
            ->distinct()
            ->orderBy('genero')
            ->pluck('genero');

        // Consultar las películas activas.
        // when aplica los filtros solo cuando fueron enviados.
        $peliculas = Pelicula::query()
            ->where('estado', 'activa')

            // Filtrar películas por coincidencia en el título.
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where('titulo', 'like', '%' . $buscar . '%');
            })

            // Filtrar películas por género.
            ->when($genero, function ($consulta, $genero) {
                $consulta->where('genero', $genero);
            })

            ->get();

        // Mostrar la cartelera con las películas y filtros.
        return view('compra.cartelera', compact(
            'peliculas',
            'buscar',
            'genero',
            'generos'
        ));
    }

    /**
- Muestra el catálogo público de confitería.
     *
- Solo presenta productos activos que tengan stock.
- Permite realizar búsquedas y filtrar por categoría.
     */
    public function catalogoConfiteria(Request $request): View
    {
        // Obtener los filtros seleccionados por el usuario.
        $buscar = $request->input('buscar');
        $categoria = $request->input('categoria');

        // Consultar productos activos con existencias disponibles.
        $productos = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)

            // Buscar productos por nombre.
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where('nombre', 'like', '%' . $buscar . '%');
            })

            // Filtrar productos por categoría.
            ->when($categoria, function ($consulta, $categoria) {
                $consulta->where('categoria', $categoria);
            })

            // Ordenar los resultados para facilitar su visualización.
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        // Obtener las categorías de los productos disponibles.
        // distinct evita mostrar categorías repetidas.
        $categorias = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)
            ->select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        // Recuperar las cantidades guardadas en el carrito.
        // Si no existe un carrito, se utiliza un arreglo vacío.
        $cantidades = $request->session()->get('confiteria', []);

        // Sumar las unidades agregadas al carrito.
        $totalProductos = array_sum($cantidades);

        // Enviar la información al catálogo público.
        return view('confiteria', compact(
            'productos',
            'categorias',
            'buscar',
            'categoria',
            'cantidades',
            'totalProductos'
        ));
    }

    /**
- Agrega un producto de confitería al carrito.
     *
- Valida el producto, la cantidad solicitada
- y la disponibilidad de stock.
     */
    public function agregarConfiteria(Request $request): RedirectResponse
    {
        // Validar los datos recibidos del formulario.
        $datos = $request->validate([
            'producto_id' => 'required|integer|exists:productos_confiteria,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        // Buscar el producto en la base de datos.
        $producto = ProductoConfiteria::findOrFail($datos['producto_id']);

        // Impedir agregar productos inactivos o sin existencias.
        if ($producto->estado !== 'activo' || $producto->stock <= 0) {
            return redirect()
                ->route('confiteria')
                ->with('error', 'Este producto no está disponible.');
        }

        // Recuperar el carrito almacenado en la sesión.
        $carrito = $request->session()->get('confiteria', []);

        // Sumar la cantidad solicitada a la que ya existe.
        // Si el producto aún no está en el carrito, comienza en cero.
        $nuevaCantidad = (int) ($carrito[$producto->id] ?? 0)
            + (int) $datos['cantidad'];

        // Verificar que la cantidad acumulada no supere el stock.
        if ($nuevaCantidad > $producto->stock) {
            return redirect()
                ->route('confiteria')
                ->with('error', 'No hay suficiente stock disponible para esa cantidad.');
        }

        // Actualizar la cantidad del producto.
        $carrito[$producto->id] = $nuevaCantidad;

        // Guardar el carrito actualizado en la sesión.
        $request->session()->put('confiteria', $carrito);

        // Regresar al catálogo con un mensaje de confirmación.
        return redirect()
            ->route('confiteria')
            ->with('success', 'Producto agregado al carrito correctamente.');
    }

    /**
- Actualiza la cantidad de un producto del carrito.
     *
- Verifica que el producto exista, esté activo
- y tenga suficiente stock.
     */
    public function actualizarCantidadConfiteria(
        Request $request,
        int $producto
    ): RedirectResponse {
        // Validar que la cantidad sea un entero positivo.
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1']
        ]);

        // Buscar el producto mediante su identificador.
        $productoConfiteria = ProductoConfiteria::findOrFail($producto);

        // Comprobar que el producto continúa activo.
        if ($productoConfiteria->estado !== 'activo') {
            return redirect()
                ->route('carrito')
                ->with('error', 'Este producto ya no está disponible.');
        }

        // Evitar solicitar una cantidad superior al stock.
        if ($datos['cantidad'] > $productoConfiteria->stock) {
            return redirect()
                ->route('carrito')
                ->with('error', 'No hay suficiente stock disponible.');
        }

        // Recuperar los productos almacenados en la sesión.
        $carrito = $request->session()->get('confiteria', []);

        // Verificar que el producto ya pertenezca al carrito.
        if (!array_key_exists($productoConfiteria->id, $carrito)) {
            return redirect()
                ->route('carrito')
                ->with('error', 'El producto no se encuentra en tu carrito.');
        }

        // Reemplazar la cantidad anterior por la nueva.
        $carrito[$productoConfiteria->id] = (int) $datos['cantidad'];

        // Guardar los cambios en la sesión.
        $request->session()->put('confiteria', $carrito);

        // Volver al carrito con el resultado de la operación.
        return redirect()
            ->route('carrito')
            ->with('success', 'Cantidad actualizada correctamente.');
    }

    /**
- Elimina un producto del carrito de confitería.
     *
- La eliminación se realiza en la sesión,
- sin borrar el producto de la base de datos.
     */
    public function eliminarConfiteria(
        Request $request,
        int $producto
    ): RedirectResponse {
        // Recuperar el carrito actual.
        $carrito = $request->session()->get('confiteria', []);

        // Comprobar que el producto exista en el carrito.
        if (!array_key_exists($producto, $carrito)) {
            return redirect()
                ->route('carrito')
                ->with('error', 'El producto no se encuentra en tu carrito.');
        }

        // Eliminar el producto del arreglo de la sesión.
        unset($carrito[$producto]);

        // Guardar el carrito actualizado.
        $request->session()->put('confiteria', $carrito);

        // Redirigir al carrito con un mensaje informativo.
        return redirect()
            ->route('carrito')
            ->with('success', 'Producto eliminado del carrito correctamente.');
    }

    /**
- Muestra las funciones de una película seleccionada.
     *
- Permite consultar los horarios según la fecha
- y continuar hacia la selección de asientos.
     */
    public function funciones(
        string $pelicula,
        Request $request
    ): View|RedirectResponse {
        // Buscar la película y comprobar que esté activa.
        $pelicula = Pelicula::query()
            ->where('estado', 'activa')
            ->findOrFail($pelicula);

        // Obtener las fechas de las funciones de la película.
        // unique evita repetir fechas en el selector.
        $fechas = $pelicula->funciones()
            ->orderBy('fecha')
            ->pluck('fecha')
            ->unique();

        // Utilizar la fecha enviada por el usuario.
        // Si no se envió, seleccionar la primera disponible.
        $fechaSeleccionada = $request->input('fecha') ?: $fechas->first();

        // Obtener las funciones correspondientes a la fecha.
        $funciones = $pelicula->funciones()
            ->where('fecha', $fechaSeleccionada)
            ->orderBy('hora_inicio')
            ->get();

        // Recuperar el identificador de la función seleccionada.
        $funcionId = $request->input('funcion_id');

        // Verificar que la función seleccionada exista
        // entre las funciones mostradas para esa fecha.
        if ($funcionId) {
            foreach ($funciones as $funcion) {
                if ($funcion->id == $funcionId) {
                    return redirect()->route('asientos', $funcion->id);
                }
            }

            // Regresar a la selección de horarios si no es válida.
            return redirect()->route('funciones', [
                'pelicula' => $pelicula->id,
                'fecha' => $fechaSeleccionada,
            ])->with('error', 'Selecciona un horario válido.');
        }

        // Mostrar película, fechas y horarios disponibles.
        return view('compra.funciones', compact(
            'pelicula',
            'fechas',
            'fechaSeleccionada',
            'funciones'
        ));
    }


    /**
- Consulta las butacas vendidas de la función y conserva
- los asientos seleccionados al regresar a esta pantalla.
     */
    public function asientos(string $funcion, Request $request): View
    {
        // Consultar la función y cargar película y sala.
        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($funcion);

        // Consultar los asientos que ya están ocupados.
        $ocupados = DB::table('detalle_entradas')
            ->where('funcion_id', $funcion->id)
            ->whereIn('estado', ['vigente', 'usado'])
            ->pluck('asiento')
            ->toArray();

        // Recuperar los asientos enviados al regresar a esta pantalla.
        $seleccionados = $request->query('asientos', []);

        // Asegurar que el dato recibido sea un arreglo.
        if (!is_array($seleccionados)) {
            $seleccionados = [];
        }

        // Eliminar valores repetidos y datos que no sean cadenas.
        $seleccionados = array_values(array_unique(
            array_filter($seleccionados, 'is_string')
        ));

        return view('compra.asientos', compact(
            'funcion',
            'ocupados',
            'seleccionados'
        ));
    }


    // Paso de confitería dentro del flujo de compra de entradas
    public function confiteria(Request $request): View|RedirectResponse
    {
        // Validar los datos de la selección de entradas.
        $datos = $this->validarSeleccion($request);

        // Consultar la función con su película y sala.
        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($datos['funcion_id']);

        // Recuperar los asientos seleccionados.
        $asientos = $datos['asientos'];

        // Verificar que los asientos sigan disponibles.
        $error = $this->verificarAsientos($funcion, $asientos);

        if ($error) {
            return redirect()
                ->route('asientos', $funcion->id)
                ->with('error', $error);
        }

        // Consultar los productos activos y disponibles.
        $productos = ProductoConfiteria::where('estado', 'activo')
            ->where('stock', '>', 0)
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        // Recuperar las cantidades previamente seleccionadas.
        $cantidades = $request->session()->get('confiteria', []);

        // Mostrar la selección de confitería del flujo de entradas.
        return view('compra.confiteria', compact(
            'funcion',
            'asientos',
            'productos',
            'cantidades'
        ));
    }

    /**
- Guarda la selección de productos de confitería
- asociada al proceso de compra de entradas.
     *
- Valida los asientos, productos y cantidades
- antes de continuar hacia el resumen.
     */
    public function guardarConfiteria(Request $request): RedirectResponse
    {
        // Validar la función y los asientos seleccionados.
        $datos = $this->validarSeleccion($request);

        // Consultar la función y su sala.
        $funcion = Funcion::with('sala')
            ->findOrFail($datos['funcion_id']);

        // Comprobar nuevamente la disponibilidad de asientos.
        $error = $this->verificarAsientos(
            $funcion,
            $datos['asientos']
        );

        if ($error) {
            return redirect()
                ->route('asientos', $funcion->id)
                ->with('error', $error);
        }

        // Validar las cantidades enviadas desde la vista.
        // Se permiten cantidades iguales a cero para productos
        // que el usuario no desea incluir en la compra.
        $seleccion = $request->validate([
            'productos' => ['nullable', 'array'],
            'productos.*' => ['required', 'integer', 'min:0'],
        ]);

        // Preparar un nuevo arreglo para el carrito.
        $carrito = [];

        // Recorrer cada producto seleccionado.
        foreach (($seleccion['productos'] ?? []) as $productoId => $cantidad) {
            $cantidad = (int) $cantidad;

            // Ignorar los productos cuya cantidad sea cero.
            if ($cantidad <= 0) {
                continue;
            }

            // Consultar el producto en la base de datos.
            $producto = ProductoConfiteria::find($productoId);

            // Detener el proceso si el producto no está disponible.
            if (!$producto || $producto->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'productos' => 'Uno de los productos seleccionados ya no está disponible.',
                ]);
            }

            // Validar que exista suficiente stock.
            if ($cantidad > $producto->stock) {
                throw ValidationException::withMessages([
                    'productos' => "No hay suficiente stock de {$producto->nombre}.",
                ]);
            }

            // Guardar el ID del producto y su cantidad.
            $carrito[$producto->id] = $cantidad;
        }

        // Guardar los productos y cantidades en la sesión.
        // Los precios se consultan posteriormente en la BD.
        $request->session()->put('confiteria', $carrito);

        // Guardar los datos de las entradas seleccionadas.
        $request->session()->put('compra', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);

        // Continuar hacia el resumen de la compra.
        return redirect()->route('resumen', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);
    }

    /**
- Permite continuar la compra de entradas
- sin agregar productos de confitería.
     */
    public function omitirConfiteria(Request $request): RedirectResponse
    {
        // Validar la selección de función y asientos.
        $datos = $this->validarSeleccion($request);

        // Eliminar los productos de confitería de la sesión.
        $request->session()->forget('confiteria');

        // Mantener la función y los asientos seleccionados.
        $request->session()->put('compra', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);

        // Continuar al resumen sin productos adicionales.
        return redirect()->route('resumen', [
            'funcion_id' => $datos['funcion_id'],
            'asientos' => $datos['asientos'],
        ]);
    }

    /**
- Muestra el contenido actual del carrito.
     *
- Calcula por separado los importes de entradas
- y productos de confitería.
     */
    public function carrito(Request $request): View
    {
        // Recuperar los productos guardados en la sesión.
        $carrito = $request->session()->get('confiteria', []);

        // Obtener los datos y subtotales de cada producto.
        $productosConfiteria = $this->obtenerProductosCarrito($carrito);

        // Calcular el importe acumulado de confitería.
        $totalConfiteria = round(
            $productosConfiteria->sum('subtotal'),
            2
        );

        // Recuperar la información de entradas de la sesión.
        $compraSesion = $request->session()->get('compra');

        // Inicializar los valores de entradas.
        // Si no existen entradas, estos valores permanecen vacíos.
        $funcion = null;
        $asientos = [];
        $totalEntradas = 0;

        // Comprobar si se almacenó una función con asientos.
        if (
            $compraSesion &&
            !empty($compraSesion['funcion_id']) &&
            !empty($compraSesion['asientos'])
        ) {
            // Consultar la función y sus relaciones.
            $funcion = Funcion::with(['pelicula', 'sala'])
                ->find($compraSesion['funcion_id']);

            if ($funcion) {
                // Recuperar los asientos seleccionados.
                $asientos = $compraSesion['asientos'];

                // Calcular el importe de las entradas.
                $totalEntradas = round(
                    count($asientos) * (float) $funcion->precio_entrada,
                    2
                );
            }
        }

        // Calcular el monto total de la compra.
        $total = round($totalEntradas + $totalConfiteria, 2);

        // Identificar si no existen entradas ni productos.
        $carritoVacio = $productosConfiteria->isEmpty()
            && empty($asientos);

        // Mostrar el carrito con sus productos e importes.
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

    public function cancelarCarrito(Request $request): RedirectResponse
    {
        $request->session()->forget(['confiteria', 'compra']);

        return redirect()->route('carrito')
            ->with('success', 'Tu carrito ha sido vaciado.');
    }

    /**
- Muestra el resumen de una compra de entradas.
     *
- Verifica la función y los asientos,
- calcula los importes y presenta el total.
     */
    public function resumen(Request $request): View|RedirectResponse
    {
        // Validar los datos de función y asientos.
        $datos = $this->validarSeleccion($request);

        // Consultar la función, película y sala.
        $funcion = Funcion::with(['pelicula', 'sala'])
            ->findOrFail($datos['funcion_id']);

        // Recuperar los asientos seleccionados.
        $asientos = $datos['asientos'];

        // Guardar la selección actual en la sesión.
        $request->session()->put('compra', [
            'funcion_id' => $funcion->id,
            'asientos' => $asientos,
        ]);

        // Verificar la disponibilidad de los asientos.
        $error = $this->verificarAsientos($funcion, $asientos);

        if ($error) {
            return redirect()
                ->route('asientos', $funcion->id)
                ->with('error', $error);
        }

        // Calcular la cantidad de entradas seleccionadas.
        $cantidad = count($asientos);

        // Calcular el importe total de las entradas.
        $totalEntradas = round(
            $cantidad * (float) $funcion->precio_entrada,
            2
        );

        // Recuperar el carrito de productos de confitería.
        $carrito = $request->session()->get('confiteria', []);

        // Consultar los productos y calcular sus subtotales.
        $productosConfiteria = $this->obtenerProductosCarrito($carrito);

        // Calcular el total de productos de confitería.
        $totalConfiteria = round(
            $productosConfiteria->sum('subtotal'),
            2
        );

        // Sumar los importes de entradas y confitería.
        $total = round($totalEntradas + $totalConfiteria, 2);

        // Mostrar el resumen antes de continuar con el pago.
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

    /**
- MÉTODO PRIVADO: Obtener productos del carrito.
     *
- Consulta los productos usando sus identificadores
- y calcula el subtotal correspondiente a cada uno.
     *
- Este método se reutiliza en carrito() y resumen().
     */
    private function obtenerProductosCarrito(array $carrito)
    {
        // Si no hay productos, devolver una colección vacía.
        if (empty($carrito)) {
            return collect();
        }

        // Consultar todos los productos cuyos IDs estén en el carrito.
        $productos = ProductoConfiteria::whereIn(
            'id',
            array_keys($carrito)
        )->get();

        // Recorrer los productos y agregar datos calculados.
        return $productos->map(function ($producto) use ($carrito) {

            // Obtener la cantidad seleccionada del producto.
            $cantidad = (int) ($carrito[$producto->id] ?? 0);

            // Incorporar la cantidad al objeto utilizado en la vista.
            $producto->cantidad_seleccionada = $cantidad;

            // Calcular el importe parcial: cantidad por precio.
            $producto->subtotal = round(
                $cantidad * (float) $producto->precio,
                2
            );

            // Devolver el producto con sus datos calculados.
            return $producto;
        });
    }

    /**
- MÉTODO PRIVADO: Validar selección de entradas.
     *
- Comprueba que se haya seleccionado una función
- válida y al menos un asiento.
     *
- También impide recibir asientos repetidos.
     */
    private function validarSeleccion(Request $request): array
    {
        return $request->validate([
            // La función debe existir en la tabla funciones.
            'funcion_id' => [
                'required',
                'integer',
                'exists:funciones,id'
            ],

            // Debe recibirse un arreglo con al menos un asiento.
            'asientos' => [
                'required',
                'array',
                'min:1'
            ],

            // Cada asiento debe ser un texto y no estar repetido.
            'asientos.*' => [
                'required',
                'string',
                'distinct'
            ],
        ]);
    }

    /**
- MÉTODO PRIVADO: Verificar disponibilidad de asientos.
     *
- Realiza dos validaciones principales:
     *
- 1. Verifica que los asientos existan dentro de la sala.
- 2. Comprueba que no estén registrados como vendidos.
     *
- Devuelve un mensaje de error si encuentra un problema.
- Si todo está correcto, devuelve null.
     */
    private function verificarAsientos(
        Funcion $funcion,
        array $asientos
    ): ?string {
        // Definir las filas y columnas contempladas por el sistema.
        $filas = ['A', 'B', 'C', 'D', 'E', 'F'];
        $columnas = [1, 2, 3, 4, 5, 6, 7, 8];

        // Arreglo donde se guardarán los asientos válidos.
        $validos = [];

        // Recorrer las filas disponibles.
        foreach ($filas as $indice => $fila) {

            // Verificar que la fila pertenezca a la sala.
            if ($indice < $funcion->sala->filas) {

                // Recorrer las columnas disponibles.
                foreach ($columnas as $columna) {

                    // Verificar que la columna pertenezca a la sala.
                    if ($columna <= $funcion->sala->columnas) {

                        // Construir identificadores como A1, A2, B1, etc.
                        $validos[] = $fila . $columna;
                    }
                }
            }
        }

        // Comprobar que cada asiento seleccionado
        // pertenezca a la distribución de la sala.
        foreach ($asientos as $asiento) {
            if (!in_array($asiento, $validos, true)) {
                return 'Hay un asiento que no pertenece a esta sala.';
            }
        }

        // Consultar los asientos ocupados de la función.
        // Se consideran los estados utilizados originalmente
        // por este método en el controlador.
        $yaOcupados = DB::table('detalle_entradas')
            ->where('funcion_id', $funcion->id)
            ->whereIn('estado', ['vigente', 'utilizada'])
            ->whereIn('asiento', $asientos)
            ->pluck('asiento')
            ->toArray();

        // Si existen asientos ocupados, informar cuáles son.
        if (!empty($yaOcupados)) {
            $lista = implode(', ', $yaOcupados);

            return "Los siguientes asientos ya fueron comprados: {$lista}. Por favor selecciona otros.";
        }

        // Si no se encontraron problemas,
        // la selección supera las verificaciones realizadas.
        return null;
    }
}
