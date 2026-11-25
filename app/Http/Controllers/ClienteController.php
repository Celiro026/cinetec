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

        // Película de cada compra (se toma la función de su primera entrada)
        $peliculas = DB::table('detalle_entradas')
            ->join('funciones', 'detalle_entradas.funcion_id', '=', 'funciones.id')
            ->join('peliculas', 'funciones.pelicula_id', '=', 'peliculas.id')
            ->whereIn('detalle_entradas.compra_id', $ids)
            ->select('detalle_entradas.compra_id', 'peliculas.titulo')
            ->get()
            ->unique('compra_id')
            ->keyBy('compra_id');

        // Cantidad de entradas de cada compra
        $cantidades = DB::table('detalle_entradas')
            ->whereIn('compra_id', $ids)
            ->select('compra_id', DB::raw('COUNT(*) as total'))
            ->groupBy('compra_id')
            ->pluck('total', 'compra_id');

        return view('cliente.compras', compact('compras', 'peliculas', 'cantidades'));
    }
}