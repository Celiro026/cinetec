<?php

namespace App\Http\Controllers;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Response;

class CodigoQrController extends Controller
{
    /**
     * Genera un código QR de demostración.
     */
    public function generar(string $referencia): Response
    {
        $resultado = (new Builder(
            writer: new SvgWriter(),
            data: $referencia,
            size: 300,
            margin: 10
        ))->build();

        return response($resultado->getString(), 200)
            ->header('Content-Type', 'image/svg+xml');
    }
}
