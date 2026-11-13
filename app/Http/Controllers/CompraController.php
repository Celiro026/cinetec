<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use App\Models\Funcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    // Lab 12: Eloquent. Vista de inicio con películas de la base de datos.
    public function inicio()
    {
        $peliculas = Pelicula::all();
        return view('compra.inicio', compact('peliculas'));
    }

    // Lab 12: listado de películas.
    public function cartelera(Request $request)
    {
        $buscar = $request->input('buscar');
        // Lab 13: filtro por GET y condición where('campo','like',...).
        $peliculas = Pelicula::when($buscar, function ($consulta, $buscar) {
            $consulta->where('titulo', 'like', '%' . $buscar . '%');
        })->get();
        return view('compra.cartelera', compact('peliculas', 'buscar'));
    }
    
    // Muestra las funciones disponibles de una película.
    public function funciones(string $pelicula, Request $request)
    {
        // Consulta la película desde MySQL.
        $pelicula = Pelicula::findOrFail($pelicula);

        // Obtiene las fechas disponibles de la película.
        $fechas = $pelicula->funciones()
            ->orderBy('fecha')
            ->pluck('fecha')
            ->unique();

        // Recibe la fecha elegida por el usuario.
        $fechaSeleccionada = $request->input('fecha');

        // Si no se seleccionó una fecha, utiliza la primera disponible.
        if (!$fechaSeleccionada) {
            $fechaSeleccionada = $fechas->first();
        }

        // Consulta las funciones correspondientes a esa fecha.
        $funciones = $pelicula->funciones()
            ->where('fecha', $fechaSeleccionada)
            ->orderBy('hora_inicio')
            ->get();

        // Recibe el horario seleccionado.
        $funcionId = $request->input('funcion_id');

        // Cuando se pulsa Elegir asientos, comprueba la función.
        if ($funcionId) {

            foreach ($funciones as $funcion) {

                if ($funcion->id == $funcionId) {

                    return redirect()->route(
                        'asientos',
                        $funcion->id
                    );

                }

            }

            return redirect()->route('funciones', [
                'pelicula' => $pelicula->id,
                'fecha' => $fechaSeleccionada
            ])->with('error', 'Selecciona un horario válido.');
        }

        return view(
            'compra.funciones',
            compact(
                'pelicula',
                'fechas',
                'fechaSeleccionada',
                'funciones'
            )
        );
    }



    // Consulta de asientos pagados con campos verificados en phpMyAdmin.
    public function asientos(string $funcion)
    {
        $funcion = Funcion::findOrFail($funcion);
        $ocupados = $this->ocupados($funcion->id);
        return view('compra.asientos', compact('funcion', 'ocupados'));
    }

    // Carrito: valida la selección, recupera el precio real y calcula el total.
    public function resumen(Request $request)
    {
        $datos = $request->validate([
            'funcion_id' => 'required|integer|exists:funciones,id',
            'asientos' => 'required|array|min:1',
            'asientos.*' => 'required|string|distinct',
        ]);
        $funcion = Funcion::findOrFail($datos['funcion_id']);
        $asientos = $datos['asientos'];
        $error = $this->verificarAsientos($funcion, $asientos);
        if ($error) {
            return redirect()->route('asientos', $funcion->id)->with('error', $error);
        }
        $cantidad = count($asientos);
        $total = $cantidad * $funcion->precio_entrada;
        return view('compra.resumen', compact('funcion', 'asientos', 'cantidad', 'total'));
    }

    // Pantalla de selección del medio de pago (solo demostración).
    public function pago(Request $request)
    {
        $datos = $request->validate([
            'funcion_id' => 'required|integer|exists:funciones,id',
            'asientos' => 'required|array|min:1',
            'asientos.*' => 'required|string|distinct',
        ]);
        $funcion = Funcion::findOrFail($datos['funcion_id']);
        $asientos = $datos['asientos'];
        $error = $this->verificarAsientos($funcion, $asientos);
        if ($error) {
            return redirect()->route('asientos', $funcion->id)->with('error', $error);
        }
        $total = count($asientos) * $funcion->precio_entrada;
        return view('compra.pago', compact('funcion', 'asientos', 'total'));
    }

    // Confirmación de DEMOSTRACIÓN, sin pago ni escritura de compras.
    public function confirmar(Request $request)
    {
        $datos = $request->validate([
            'funcion_id' => 'required|integer|exists:funciones,id',
            'asientos' => 'required|array|min:1',
            'asientos.*' => 'required|string|distinct',
            'metodo_pago' => 'required|in:yape,tarjeta,boleteria',
        ]);
        $funcion = Funcion::findOrFail($datos['funcion_id']);
        $asientos = $datos['asientos'];
        $error = $this->verificarAsientos($funcion, $asientos);
        if ($error) {
            return redirect()->route('asientos', $funcion->id)->with('error', $error);
        }
        $total = count($asientos) * $funcion->precio_entrada;
        $metodo = $datos['metodo_pago'];
        // Este método NO inserta registros en compras ni detalle_entradas.
        return view('compra.comprobante', compact('funcion', 'asientos', 'total', 'metodo'));
    }

    // Función auxiliar: asigna ocupado solo a entradas de compras pagadas.
    private function ocupados(int $funcionId): array
    {
        return DB::table('detalle_entradas')
            ->join('compras', 'detalle_entradas.compra_id', '=', 'compras.id')
            ->where('detalle_entradas.funcion_id', $funcionId)
            ->where('compras.estado', 'pagada')
            ->whereIn('detalle_entradas.estado', ['vigente', 'utilizada'])
            ->pluck('detalle_entradas.asiento')->toArray();
    }

    // Validación adicional de dominio para evitar asientos inventados en URL.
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
            if (!in_array($asiento, $validos)) {
                return 'Hay un asiento que no pertenece a esta sala.';
            }
        }
        $ocupados = $this->ocupados($funcion->id);
        foreach ($asientos as $asiento) {
            if (in_array($asiento, $ocupados)) {
                return 'Uno de los asientos seleccionados ya está ocupado.';
            }
        }
        return null;
    }
    
}
