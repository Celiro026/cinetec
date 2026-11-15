<?php



namespace App\Http\Controllers;



use App\Models\Funcion;

use App\Models\Pelicula;

use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;

use Illuminate\Validation\ValidationException;

use Illuminate\View\View;



class CompraController extends Controller

{

    // HOME: consultar películas desde MySQL (laboratorio 12).

    public function inicio(): View

    {

        $peliculas = Pelicula::orderBy('id', 'desc')

        ->limit(3)

        ->get();

        return view('compra.inicio', compact('peliculas'));

    }



    // CARTELERA: listar y buscar películas.

    public function cartelera(Request $request): View

    {

        $buscar = $request->input('buscar');

        $peliculas = Pelicula::when($buscar, function ($consulta, $buscar) {

            $consulta->where('titulo', 'like', '%' . $buscar . '%');

        })->get();



        return view('compra.cartelera', compact('peliculas', 'buscar'));

    }



    // FUNCIONES: elegir fecha y horario.

    public function funciones(string $pelicula, Request $request)

    {

        $pelicula = Pelicula::findOrFail($pelicula);

        $fechas = $pelicula->funciones()->orderBy('fecha')

            ->pluck('fecha')->unique();

        $fechaSeleccionada = $request->input('fecha') ?: $fechas->first();

        $funciones = $pelicula->funciones()

            ->where('fecha', $fechaSeleccionada)

            ->orderBy('hora_inicio')->get();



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

            'pelicula', 'fechas', 'fechaSeleccionada', 'funciones'

        ));

    }


    // ASIENTOS: consultar butacas ya vendidas para esta función.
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


    // RESUMEN: validar selección y calcular con precio de MySQL.

    public function resumen(Request $request)

    {

        $datos = $this->validarSeleccion($request);

        $funcion = Funcion::with(['pelicula', 'sala'])->findOrFail($datos['funcion_id']);

        $asientos = $datos['asientos'];

        $error = $this->verificarAsientos($funcion, $asientos);

        if ($error) {

            return redirect()->route('asientos', $funcion->id)->with('error', $error);

        }



        $cantidad = count($asientos);

        $total = round($cantidad * (float) $funcion->precio_entrada, 2);

        return view('compra.resumen', compact('funcion', 'asientos', 'cantidad', 'total'));

    }



    // PAGO: el middleware auth comprueba que exista una sesión.

    // Mantener GET permite conservar funcion_id/asientos[] al regresar del login.

    public function pago(Request $request)

    {

        $this->verificarCuentaActiva($request);

        $datos = $this->validarSeleccion($request);

        $funcion = Funcion::with(['pelicula', 'sala'])->findOrFail($datos['funcion_id']);

        $asientos = $datos['asientos'];

        $error = $this->verificarAsientos($funcion, $asientos);

        if ($error) {

            return redirect()->route('asientos', $funcion->id)->with('error', $error);

        }



        $total = round(count($asientos) * (float) $funcion->precio_entrada, 2);

        $cliente = $request->user();

        return view('compra.pago', compact('funcion', 'asientos', 'total', 'cliente'));

    }



    // CONFIRMAR: guarda compra y entradas en una transacción (pago simulado).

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

        $compraId = DB::transaction(function () use ($datos, $cliente) {

            // Todos los intentos de compra de esta función deben bloquear esta fila.

            $funcion = Funcion::whereKey($datos['funcion_id'])

                ->lockForUpdate()->firstOrFail();

            $funcion->load('sala');



            $error = $this->verificarAsientos($funcion, $datos['asientos']);

            if ($error) {

                throw ValidationException::withMessages(['asientos' => $error]);

            }



            $precio = (float) $funcion->precio_entrada;

            $total = round(count($datos['asientos']) * $precio, 2);

            $ahora = now();



            // Se usa el ID autoincremental como correlativo único por comprobante.

            $id = DB::table('compras')->insertGetId([

                'user_id' => $cliente->id,

                'metodo_pago' => $datos['metodo_pago'],

                'total_entradas' => $total,

                'total_confiteria' => 0,

                'monto_total' => $total,

                'estado' => 'pagada', // Simulación: no se carga dinero real.

                'created_at' => $ahora,

                'updated_at' => $ahora,

            ]);



            foreach ($datos['asientos'] as $asiento) {

                DB::table('detalle_entradas')->insert([

                    'compra_id' => $id,

                    'funcion_id' => $funcion->id,

                    'asiento' => $asiento,

                    'precio_unitario' => $precio,

                    'qr_codigo' => (string) Str::uuid(), // Identificador, no imagen QR.

                    'estado' => 'vigente',

                    'created_at' => $ahora,

                    'updated_at' => $ahora,

                ]);

            }



            return $id;

        });



        // Patrón POST/Redirect/GET: actualizar el comprobante no crea otra venta.

        return redirect()->route('comprobante', ['compra' => $compraId]);

    }



    // COMPROBANTE: solo su propietario puede ver la compra.

    public function comprobante(Request $request, int $compra): View

    {

        $this->verificarCuentaActiva($request);

        $registro = DB::table('compras')->where('id', $compra)->first();

        abort_unless($registro, 404);

        abort_unless((int) $registro->user_id === (int) $request->user()->id, 403);



        $entradas = DB::table('detalle_entradas')

            ->where('compra_id', $registro->id)->orderBy('asiento')->get();

        abort_if($entradas->isEmpty(), 404);



        $funcion = Funcion::with(['pelicula', 'sala'])

            ->findOrFail($entradas->first()->funcion_id);



        $cliente = $request->user();

        $numeroComprobante = 'B001-' . str_pad((string) $registro->id, 8, '0', STR_PAD_LEFT);

        $asientos = $entradas->pluck('asiento')->all();

        $total = (float) $registro->monto_total;

        $metodo = $registro->metodo_pago;

        $compra = $registro;



        return view('compra.comprobante', compact(

            'cliente', 'compra', 'numeroComprobante',

            'funcion', 'asientos', 'total', 'metodo'

        ));

    }



    // Validación común de la selección desde resumen/pago.

    private function validarSeleccion(Request $request): array

    {

        return $request->validate([

            'funcion_id' => ['required', 'integer', 'exists:funciones,id'],

            'asientos' => ['required', 'array', 'min:1'],

            'asientos.*' => ['required', 'string', 'distinct'],

        ]);

    }



    // Verifica que una cuenta desactivada no pueda pagar.

    // Esto no sustituye bloquear el login de cuentas inactivas en Fortify.

    private function verificarCuentaActiva(Request $request): void

    {

        abort_unless($request->user(), 401);

        abort_if($request->user()->estado !== 'activo', 403, 'La cuenta está inactiva.');

    }



    // Solo validar que los asientos pertenecen a la sala; no bloquear ocupados.

    // Validar que los asientos pertenecen a la sala y estén disponibles.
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
