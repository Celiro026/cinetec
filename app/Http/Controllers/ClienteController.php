<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClienteController extends Controller
{
    // Perfil del usuario con sesión iniciada
    public function perfil(Request $request): View
    {
        $usuario = $request->user();

        $totalCompras = DB::table('compras')
            ->where('user_id', $usuario->id)
            ->count();

        $totalGastado = DB::table('compras')
            ->where('user_id', $usuario->id)
            ->where('estado', 'pagada')
            ->sum('monto_total');

        return view('cliente.perfil', compact('usuario', 'totalCompras', 'totalGastado'));
    }

    // Historial de compras del usuario
    public function compras(Request $request): View
{
    $compras = DB::table('compras')
        ->where('user_id', $request->user()->id)
        ->orderByDesc('created_at')
        ->paginate(10);

    $ids = $compras->pluck('id');
    // pluck: obtiene los ID de las compras.

    $peliculas = DB::table('detalle_entradas')
        ->join('funciones', 'detalle_entradas.funcion_id', '=', 'funciones.id')
        ->join('peliculas', 'funciones.pelicula_id', '=', 'peliculas.id')
        ->whereIn('detalle_entradas.compra_id', $ids)
        ->select('detalle_entradas.compra_id', 'peliculas.titulo')
        ->get()
        ->unique('compra_id')
        // unique: evita repetir registros de una misma compra.
        ->keyBy('compra_id');
        // keyBy: organiza los resultados por ID de compra.

    $cantidades = DB::table('detalle_entradas')
        ->whereIn('compra_id', $ids)
        ->select('compra_id', DB::raw('COUNT(*) as total'))
        // COUNT: cuenta las entradas. AS total: nombre del resultado.
        ->groupBy('compra_id')
        // groupBy: agrupa las entradas por compra.
        ->pluck('total', 'compra_id');
        // pluck: obtiene la cantidad usando el ID de compra como clave.

    return view('cliente.compras', compact('compras', 'peliculas', 'cantidades'));
}
}