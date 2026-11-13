
{{-- LABORATORIO 10: Vista Blade y estilos de CineTec --}}
{{-- LABORATORIO 12: Datos de funciones y asientos --}}
{{-- LABORATORIO 13: Formulario GET --}}

<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. ENCABEZADO DE LA PÁGINA                    --}}
    {{-- ============================================ --}}

    <header class="bg-marca px-6 py-6 text-white">

        <div class="mx-auto max-w-6xl">

            <h1 class="text-3xl font-bold">
                Selecciona tus asientos
            </h1>

            <p>
                Elige los asientos disponibles para tu función.
            </p>

        </div>

    </header>


    {{-- ============================================ --}}
    {{-- 2. CONTENIDO PRINCIPAL                        --}}
    {{-- ============================================ --}}

    <main class="mx-auto max-w-6xl px-6 py-8">


        {{-- ======================================== --}}
        {{-- 3. INDICADOR DE PROGRESO                 --}}
        {{-- ETAPA ACTUAL: ASIENTOS                   --}}
        {{-- ======================================== --}}

        <div class="mb-6 flex flex-wrap gap-3 text-sm font-semibold">

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                1. Película y función
            </span>

            <span class="rounded-full bg-marca px-4 py-2 text-white shadow-sm">
                2. Asientos
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                3. Carrito
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                4. Pago
            </span>

        </div>


        {{-- ======================================== --}}
        {{-- 4. MENSAJES DE ERROR                     --}}
        {{-- ======================================== --}}

        @if (session('error'))

            <p class="mb-4 rounded bg-red-100 p-4 text-red-700">
                {{ session('error') }}
            </p>

        @endif


        @if ($errors->any())

            <p class="mb-4 rounded bg-red-100 p-4 text-red-700">
                Selecciona al menos un asiento válido.
            </p>

        @endif


        {{-- ======================================== --}}
        {{-- 5. DISTRIBUCIÓN DE LA PÁGINA             --}}
        {{-- ======================================== --}}

        <div class="grid gap-5 md:grid-cols-3">


            {{-- ==================================== --}}
            {{-- 6. MAPA DE ASIENTOS                  --}}
            {{-- ==================================== --}}

            <section class="rounded-lg bg-white p-6 shadow-md md:col-span-2">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Mapa de la sala
                </h2>


                {{-- Pantalla del cine --}}
                <div class="mb-6 rounded bg-blue-100 p-3 text-center text-xs font-bold text-blue-700">
                    P A N T A L L A
                </div>


                {{-- ==================================== --}}
                {{-- 7. FORMULARIO DE SELECCIÓN           --}}
                {{-- ==================================== --}}

                <form
                    method="GET"
                    action="{{ route('resumen') }}"
                >

                    {{-- Identificador de la función --}}
                    <input
                        type="hidden"
                        name="funcion_id"
                        value="{{ $funcion->id }}"
                    >


                    {{-- ==================================== --}}
                    {{-- 8. GENERACIÓN DE FILAS Y COLUMNAS    --}}
                    {{-- ==================================== --}}

                    <div class="space-y-2">

                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $indice => $fila)

                            {{-- Verifica las filas de la sala --}}
                            @if ($indice < $funcion->sala->filas)

                                <div class="flex items-center justify-center gap-2">

                                    {{-- Letra de la fila --}}
                                    <span class="w-5 text-center text-sm text-gray-600">
                                        {{ $fila }}
                                    </span>


                                    {{-- Recorre las columnas --}}
                                    @foreach ([1, 2, 3, 4, 5, 6, 7, 8] as $columna)

                                        @if ($columna <= $funcion->sala->columnas)

                                            {{-- Forma el código A1, A2, B1, etc. --}}
                                            @php
                                                $asiento = $fila . $columna;
                                            @endphp


                                            {{-- ASIENTO OCUPADO --}}
                                            @if (in_array($asiento, $ocupados))

                                                <span class="rounded bg-gray-400 px-2 py-2 text-xs text-white">
                                                    {{ $columna }}
                                                </span>


                                            {{-- ASIENTO DISPONIBLE --}}
                                            @else

                                                <label class="rounded border border-marca bg-blue-50 px-2 py-2 text-xs text-petroleo">

                                                    <input
                                                        type="checkbox"
                                                        name="asientos[]"
                                                        value="{{ $asiento }}"
                                                        class="mr-1"
                                                    >

                                                    {{ $columna }}

                                                </label>

                                            @endif

                                        @endif

                                    @endforeach

                                </div>

                            @endif

                        @endforeach

                    </div>


                    {{-- ==================================== --}}
                    {{-- 9. LEYENDA DE ASIENTOS              --}}
                    {{-- ==================================== --}}

                    <div class="mt-6 text-center text-xs text-gray-600">
                        Casilla marcada: seleccionada · Gris: ocupada
                    </div>


                    {{-- ==================================== --}}
                    {{-- 10. CONTINUAR AL CARRITO             --}}
                    {{-- ==================================== --}}

                    <button
                        type="submit"
                        class="mt-6 block w-full rounded bg-marca px-4 py-3 font-bold text-white"
                    >
                        Continuar al carrito
                    </button>

                </form>

            </section>


            {{-- ==================================== --}}
            {{-- 11. INFORMACIÓN DE LA FUNCIÓN         --}}
            {{-- ==================================== --}}

            <aside class="rounded-lg bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Tu función
                </h2>


                <p class="mb-2">
                    <strong>Película:</strong>
                    {{ $funcion->pelicula->titulo }}
                </p>


                <p class="mb-2">
                    <strong>Sala:</strong>
                    {{ $funcion->sala->nombre_sala }}
                </p>


                <p class="mb-2">
                    <strong>Fecha:</strong>
                    {{ $funcion->fecha }}
                </p>


                <p class="mb-2">
                    <strong>Hora:</strong>
                    {{ $funcion->hora_inicio }}
                </p>


                <p class="mb-4">
                    <strong>Por entrada:</strong>
                    S/ {{ number_format($funcion->precio_entrada, 2) }}
                </p>


                <p class="text-sm text-gray-600">
                    El total se calculará al continuar
                    con las butacas seleccionadas.
                </p>


                {{-- Regresa a seleccionar funciones --}}
                <a
                    href="{{ route('funciones', $funcion->pelicula_id) }}"
                    class="mt-5 block rounded border border-marca px-4 py-3 text-center font-bold text-marca"
                >
                    Volver a funciones
                </a>

            </aside>

        </div>

    </main>

</x-layout-cinetec>
