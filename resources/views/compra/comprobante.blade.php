
{{--
    CINETEC - COMPROBANTE ACADÉMICO

    GLAB 10: Vistas Blade y Tailwind CSS.
    GLAB 12: Relaciones Eloquent.

    Nota: No es una boleta electrónica SUNAT.
--}}

<x-layout-cinetec>

    {{-- CONTENEDOR PRINCIPAL --}}
    <main class="mx-auto max-w-3xl px-6 py-12">

        {{-- TARJETA DEL COMPROBANTE --}}
        <div class="rounded-2xl bg-white p-6 shadow-lg md:p-10">

            {{-- ENCABEZADO --}}
            <div class="text-center">

                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-3xl text-green-700">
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
            <div class="mt-8 rounded-xl bg-[#102A36] p-6 text-center text-white">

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

            {{-- RESUMEN DE COMPRA --}}
            <section class="mt-6">

                <h2 class="mb-4 text-xl font-bold text-[#102A36]">
                    Resumen de compra
                </h2>

                {{-- TOTAL DE ENTRADAS --}}
                <div class="flex justify-between py-2">

                    <span>
                        Entradas
                    </span>

                    <span>
                        S/ {{ number_format($compra->total_entradas, 2) }}
                    </span>

                </div>

                {{-- TOTAL DE CONFITERÍA --}}
                <div class="flex justify-between py-2">

                    <span>
                        Confitería
                    </span>

                    <span>
                        S/ {{ number_format($compra->total_confiteria, 2) }}
                    </span>

                </div>

                {{-- MONTO TOTAL --}}
                <div class="mt-3 flex justify-between border-t pt-4 text-2xl font-bold text-[#102A36]">

                    <span>
                        Total
                    </span>

                    <span>
                        S/ {{ number_format($total, 2) }}
                    </span>

                </div>

                {{-- MÉTODO DE PAGO --}}
                <p class="mt-4 text-sm text-gray-600">

                    <strong>
                        Método de pago:
                    </strong>

                    {{ strtoupper($metodo) }}

                </p>

            </section>

            {{-- BOTÓN VOLVER AL INICIO --}}
            <div class="mt-8 flex flex-wrap justify-center gap-3 print:hidden">

                <a href="{{ route('inicio') }}"
                   class="rounded-lg bg-[#F28C45] px-6 py-3 font-bold text-white hover:bg-[#E67832]">

                    Volver al inicio

                </a>

            </div>

        </div>

    </main>

</x-layout-cinetec>
