
{{-- LABORATORIO 10: Vista Blade y estilos de CineTec --}}
{{-- LABORATORIO 12: Información obtenida mediante Eloquent --}}
{{-- LABORATORIO 13: Formulario GET para continuar al pago --}}

<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. ENCABEZADO DE LA PÁGINA                    --}}
    {{-- ============================================ --}}

    <header class="bg-marca px-6 py-6 text-white">

        <div class="mx-auto max-w-6xl">

            <h1 class="text-3xl font-bold">
                Mi carrito
            </h1>

            <p>
                Revisa tus entradas antes de continuar.
            </p>

        </div>

    </header>


    {{-- ============================================ --}}
    {{-- 2. CONTENIDO PRINCIPAL                        --}}
    {{-- ============================================ --}}

    <main class="mx-auto max-w-6xl px-6 py-8">


        {{-- ======================================== --}}
        {{-- 3. INDICADOR DE PROGRESO                 --}}
        {{-- ETAPA ACTUAL: CARRITO                    --}}
        {{-- ======================================== --}}

        <div class="mb-6 flex flex-wrap gap-3 text-sm font-semibold">

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                1. Película y función
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                2. Asientos
            </span>

            <span class="rounded-full bg-marca px-4 py-2 text-white shadow-sm">
                3. Carrito
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                4. Pago
            </span>

        </div>


        {{-- ======================================== --}}
        {{-- 4. DISTRIBUCIÓN DE LA PÁGINA             --}}
        {{-- ======================================== --}}

        <div class="grid gap-5 md:grid-cols-3">


            {{-- ==================================== --}}
            {{-- 5. RESUMEN DE COMPRA                 --}}
            {{-- ==================================== --}}

            <section class="rounded-lg bg-white p-6 shadow-md md:col-span-2">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Resumen de compra
                </h2>


                {{-- Película seleccionada --}}
                <p class="font-bold">
                    {{ $funcion->pelicula->titulo }}
                </p>


                {{-- Fecha, horario y sala --}}
                <p class="text-sm text-gray-600">

                    {{ $funcion->fecha }}
                    ·
                    {{ $funcion->hora_inicio }}
                    ·
                    {{ $funcion->sala->nombre_sala }}

                </p>


                {{-- Asientos seleccionados --}}
                <p class="text-sm text-gray-600">

                    Asientos:
                    {{ implode(', ', $asientos) }}

                </p>


                {{-- Cantidad de entradas y precio unitario --}}
                <p class="text-sm text-gray-600">

                    {{ $cantidad }} entrada(s)
                    ×
                    S/ {{ number_format($funcion->precio_entrada, 2) }}

                </p>


                {{-- Confitería pendiente de integración --}}
                <p class="mt-5 text-sm text-gray-600">
                    Confitería: todavía no integrada.
                </p>

            </section>


            {{-- ==================================== --}}
            {{-- 6. TOTAL DE LA COMPRA                --}}
            {{-- ==================================== --}}

            <aside class="rounded-lg bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Total
                </h2>


                {{-- Importe total de las entradas --}}
                <p class="mb-2">

                    Entradas:
                    S/ {{ number_format($total, 2) }}

                </p>


                {{-- Importe de confitería --}}
                <p class="mb-2">
                    Confitería: S/ 0.00
                </p>


                {{-- Total final --}}
                <p class="mb-5 border-t pt-3 text-xl font-bold">

                    Total:
                    S/ {{ number_format($total, 2) }}

                </p>


                {{-- ==================================== --}}
                {{-- 7. FORMULARIO PARA IR AL PAGO       --}}
                {{-- ==================================== --}}

                <form
                    method="GET"
                    action="{{ route('pago') }}"
                >

                    {{-- ID de la función --}}
                    <input
                        type="hidden"
                        name="funcion_id"
                        value="{{ $funcion->id }}"
                    >


                    {{-- Envía los asientos seleccionados --}}
                    @foreach ($asientos as $asiento)

                        <input
                            type="hidden"
                            name="asientos[]"
                            value="{{ $asiento }}"
                        >

                    @endforeach


                    {{-- Botón para continuar --}}
                    <button
                        type="submit"
                        class="w-full rounded bg-marca px-4 py-3 font-bold text-white"
                    >
                        Continuar compra
                    </button>

                </form>


                {{-- Regresa a la cartelera --}}
                <a
                    href="{{ route('cartelera') }}"
                    class="mt-3 block rounded border border-marca px-4 py-3 text-center font-bold text-marca"
                >
                    Seguir viendo películas
                </a>

            </aside>

        </div>

    </main>

</x-layout-cinetec>
