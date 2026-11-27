<?php

namespace App\Http\Controllers;

use App\Models\Funcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComprobanteController extends Controller
{
    /**
     * Muestra el comprobante de una compra registrada.
     */
    public function comprobante(Request $request, int $compra): View
    {
        // Verificar que el usuario tenga una cuenta activa.
        $this->verificarCuentaActiva($request);

        // Buscar la compra registrada.
        $registro = DB::table('compras')
            ->where('id', $compra)
            ->first();

        // Verificar que la compra exista.
        abort_unless($registro !== null, 404);

        // Verificar que la compra pertenezca al usuario autenticado.
        abort_unless(
            (int) $registro->user_id === (int) $request->user()->id,
            403
        );


        // Obtener las entradas de la compra.
        $entradas = DB::table('detalle_entradas')
            ->where('compra_id', $registro->id)
            ->orderBy('asiento')
            ->get();

        // La función solo existe cuando la compra incluye entradas.
        $funcion = null;

        if ($entradas->isNotEmpty()) {
            $funcion = Funcion::with(['pelicula', 'sala'])
                ->findOrFail($entradas->first()->funcion_id);
        }


        // Obtener los productos de confitería comprados.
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

        // Preparar los datos para la vista.
        $cliente = $request->user();

        $numeroComprobante = 'B001-' . str_pad(
            (string) $registro->id,
            8,
            '0',
            STR_PAD_LEFT
        );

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
            'entradas', // Envía las entradas y sus QR a la vista.
            'productosConfiteria',
            'total',
            'metodo'
        ));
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
}
