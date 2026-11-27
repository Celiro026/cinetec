{{--
    CINETEC - COMPROBANTE ACADÉMICO

    GLAB 10: Vistas Blade y Tailwind CSS.
    GLAB 12: Relaciones Eloquent.

    Nota: No es una boleta electrónica SUNAT.
--}}

<x-layout-cinetec>

    {{-- ESTILOS EXCLUSIVOS PARA IMPRESIÓN Y PDF --}}
    <style>
        @media print {

            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            html,
            body {
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
            }

            /*
             * Ocultar visualmente todo el sitio,
             * incluidos el header y el footer.
             */
            body * {
                visibility: hidden !important;
            }

            /*
             * Mostrar solamente el comprobante
             * y todos sus elementos internos.
             */
            #comprobante-print,
            #comprobante-print * {
                visibility: visible !important;
            }

            /*
             * Colocar el comprobante al inicio
             * de la página de impresión.
             */
            #comprobante-print {
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                max-width: none !important;

                margin: 0 !important;
                padding: 0 !important;

                background: white !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;

                color: #102A36 !important;

                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /*
             * Ocultar los botones del comprobante.
             */
            .no-print {
                display: none !important;
            }

            /*
             * Compactar el contenido para A4.
             */
            #comprobante-print {
                font-size: 11px !important;
                line-height: 1.35 !important;
            }

            #comprobante-print h1 {
                font-size: 20px !important;
            }

            #comprobante-print h2 {
                font-size: 14px !important;
                margin-bottom: 6px !important;
            }

            #comprobante-print section {
                margin-top: 10px !important;
                padding-bottom: 10px !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            #comprobante-print section p {
                margin-bottom: 4px !important;
            }

            #comprobante-print .encabezado-comprobante {
                margin-bottom: 10px !important;
            }

            #comprobante-print .icono-confirmacion {
                width: 32px !important;
                height: 32px !important;
                margin-bottom: 6px !important;
                font-size: 20px !important;
            }

            #comprobante-print .numero-comprobante {
                margin-top: 10px !important;
                padding: 12px !important;
                break-inside: avoid;
            }

            #comprobante-print .numero-comprobante p {
                margin-top: 4px !important;
            }

            #comprobante-print .contenedor-qr {
                padding: 8px !important;
                margin-bottom: 0 !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            #comprobante-print .imagen-qr {
                width: 110px !important;
                height: 110px !important;
            }

            #comprobante-print .contenedor-qr p {
                margin-top: 3px !important;
                margin-bottom: 0 !important;
            }

            #comprobante-print .resumen-compra {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            #comprobante-print .fila-total {
                font-size: 18px !important;
                padding-top: 8px !important;
            }
        }
    </style>

    {{-- CONTENEDOR PRINCIPAL --}}
    <main class="mx-auto max-w-3xl px-6 py-12">

        {{-- TARJETA DEL COMPROBANTE --}}
        <div
            id="comprobante-print"
            class="rounded-2xl bg-white p-6 shadow-lg md:p-10">

            {{-- ENCABEZADO --}}
            <div class="encabezado-comprobante text-center">

                <div
                    class="icono-confirmacion mx-auto mb-4 flex h-16 w-16
                           items-center justify-center rounded-full
                           bg-green-100 text-3xl text-green-700">
                    ✓
                </div>

                <h1 class="text-3xl font-bold text-[#102A36]">
                    ¡Compra registrada!
                </h1>

                <p class="mt-2 text-gray-600">
                    Confirmación de compra simulada de CineTec.
                </p>

            </div>

            {{-- NÚMERO DE COMPROBANTE --}}
            <div
                class="numero-comprobante mt-8 rounded-xl
                       bg-[#102A36] p-6 text-center text-white">

                <p class="text-sm uppercase tracking-widest">
                    Comprobante de demostración
                </p>

                <p class="mt-2 text-3xl font-bold text-[#F28C45]">
                    {{ $numeroComprobante }}
                </p>

                <p class="mt-2 text-sm text-gray-300">
                    Emitido:
                    {{ \Carbon\Carbon::parse($compra->created_at)->timezone('America/Lima')->format('d/m/Y H:i') }}
                </p>

            </div>

            {{-- DATOS DEL COMPRADOR --}}
            <section class="mt-8 border-b pb-6">

                <h2 class="mb-4 text-xl font-bold text-[#102A36]">
                    Datos del comprador
                </h2>

                <p class="mb-2">
                    <strong>Nombre:</strong>
                    {{ $cliente->name }}
                </p>

                <p>
                    <strong>Correo electrónico:</strong>
                    {{ $cliente->email }}
                </p>

            </section>


            @if($entradas->isNotEmpty())
            {{-- DETALLE DE ENTRADAS --}}
            <section class="mt-6 border-b pb-6">

                <h2 class="mb-4 text-xl font-bold text-[#102A36]">
                    Detalle de entradas
                </h2>

                {{-- PELÍCULA --}}
                <p class="mb-2">
                    <strong>Película:</strong>
                    {{ $funcion->pelicula->titulo }}
                </p>

                {{-- SALA --}}
                <p class="mb-2">
                    <strong>Sala:</strong>
                    {{ $funcion->sala->nombre_sala }}
                </p>

                {{-- FECHA --}}
                <p class="mb-2">
                    <strong>Fecha:</strong>
                    {{ $funcion->fecha }}
                </p>

                {{-- HORA --}}
                <p class="mb-2">
                    <strong>Hora:</strong>
                    {{ $funcion->hora_inicio }}
                </p>

                {{-- ASIENTOS --}}
                <p class="mb-2">
                    <strong>Asientos:</strong>
                    {{ implode(', ', $asientos) }}
                </p>

                {{-- CANTIDAD DE ENTRADAS --}}
                <p>
                    <strong>Cantidad de entradas:</strong>
                    {{ count($asientos) }}
                </p>

            </section>
            @endif


            {{-- CÓDIGO QR DE LA COMPRA --}}
            <section class="mt-6 border-b pb-6">

                <h2 class="mb-4 text-xl font-bold text-[#102A36]">
                    Código QR de tu compra
                </h2>

                @if($entradas->isNotEmpty())
                <p class="mb-5 text-sm text-gray-600">
                    Este comprobante incluye todas tus entradas.
                </p>
                @else
                <p class="mb-5 text-sm text-gray-600">
                    Este código identifica tu compra de productos de confitería.
                </p>
                @endif

                @php
                $contenidoQR = 'CineTec | Comprobante: '
                . $numeroComprobante;

                if ($entradas->isNotEmpty()) {
                $contenidoQR .= ' | Asientos: '
                . implode(', ', $asientos);
                }

                if ($productosConfiteria->isNotEmpty()) {
                $detalleProductos = $productosConfiteria
                ->map(fn ($producto) => $producto->nombre . ' x' . $producto->cantidad)
                ->implode(', ');

                $contenidoQR .= ' | Confiteria: ' . $detalleProductos;
                } elseif ($entradas->isEmpty()) {
                $contenidoQR .= ' | Compra exclusiva de confitería';
                }

                $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(180),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
                );

                $writer = new \BaconQrCode\Writer($renderer);

                $imagenQR = $writer->writeString($contenidoQR);

                $qrBase64 = base64_encode($imagenQR);
                @endphp

                <div class="contenedor-qr mb-5 rounded-xl border p-5 text-center">

                    <img
                        src="data:image/svg+xml;base64,{{ $qrBase64 }}"
                        alt="Código QR de la compra"
                        class="imagen-qr mx-auto h-44 w-44">

                    <p class="mt-3 text-sm font-semibold">
                        Comprobante: {{ $numeroComprobante }}
                    </p>

                    @if($entradas->isNotEmpty())
                    <p class="mt-2 text-sm text-gray-600">
                        Asientos: {{ implode(', ', $asientos) }}
                    </p>

                    <p class="mt-1 text-sm text-gray-600">
                        Total de entradas: {{ count($asientos) }}
                    </p>
                    @else
                    <p class="mt-2 text-sm text-gray-600">
                        Compra exclusiva de confitería
                    </p>
                    @endif

                </div>
            </section>

            {{-- PRODUCTOS DE CONFITERÍA --}}
            @if($productosConfiteria->isNotEmpty())
            <section class="mt-6 border-b pb-6">

                <h2 class="mb-4 text-xl font-bold text-[#102A36]">
                    Productos de confitería
                </h2>

                @foreach($productosConfiteria as $producto)
                <div class="flex justify-between gap-3 py-2 text-sm">
                    <span>
                        {{ $producto->nombre }} × {{ $producto->cantidad }}
                    </span>

                    <span class="font-semibold">
                        S/ {{ number_format($producto->subtotal, 2) }}
                    </span>
                </div>
                @endforeach

            </section>
            @endif


            {{-- RESUMEN DE COMPRA --}}
            <section class="resumen-compra mt-6">

                <h2 class="mb-4 text-xl font-bold text-[#102A36]">
                    Resumen de compra
                </h2>

                {{-- TOTAL DE ENTRADAS --}}
                <div class="flex justify-between py-2">

                    <span>Entradas</span>

                    <span>
                        S/ {{ number_format($compra->total_entradas, 2) }}
                    </span>

                </div>

                {{-- TOTAL DE CONFITERÍA --}}
                <div class="flex justify-between py-2">

                    <span>Confitería</span>

                    <span>
                        S/ {{ number_format($compra->total_confiteria, 2) }}
                    </span>

                </div>

                {{-- MONTO TOTAL --}}
                <div
                    class="fila-total mt-3 flex justify-between
                           border-t pt-4 text-2xl font-bold
                           text-[#102A36]">

                    <span>Total</span>

                    <span>
                        S/ {{ number_format($total, 2) }}
                    </span>

                </div>

                {{-- MÉTODO DE PAGO --}}
                <p class="mt-4 text-sm text-gray-600">

                    <strong>Método de pago:</strong>

                    {{ strtoupper($metodo) }}

                </p>

            </section>

            {{-- BOTONES DEL COMPROBANTE --}}
            <div
                class="no-print mt-8 flex flex-wrap
                       items-center justify-center gap-4">

                {{-- REGRESAR AL INICIO --}}
                <a
                    href="{{ route('inicio') }}"
                    class="flex min-h-12 w-64 items-center
                           justify-center rounded-lg
                           bg-[#F28C45] px-5 py-3
                           text-center font-bold text-white
                           hover:bg-[#E67832]">
                    Volver al inicio
                </a>

                {{-- IMPRIMIR O GUARDAR COMO PDF --}}
                <button
                    type="button"
                    onclick="window.print()"
                    class="flex min-h-12 w-64 items-center
                           justify-center rounded-lg
                           bg-[#0F9BA8] px-5 py-3
                           text-center font-bold text-white
                           hover:bg-[#214653]">
                    Imprimir / Guardar PDF
                </button>

            </div>

        </div>

    </main>

</x-layout-cinetec>