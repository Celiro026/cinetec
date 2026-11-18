{{-- LABORATORIO 10: Vista Blade y estilos de CineTec --}}
{{-- LABORATORIO 12: Datos de funciones y asientos --}}
{{-- LABORATORIO 13: Formulario GET --}}

<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. ENCABEZADO DE LA PÁGINA                    --}}
    {{-- ============================================ --}}

    <header class="bg-[#0F9BA8] px-6 py-6 text-white">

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

            <span class="rounded-full bg-[#0F9BA8] px-4 py-2 text-white shadow-sm">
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

                <h2 class="mb-5 text-xl font-bold text-[#102A36]">
                    Mapa de la sala
                </h2>


                {{-- Pantalla del cine (Rediseñada con la paleta) --}}
                <div class="mb-8 rounded-lg bg-[#214653] p-3 text-center text-sm font-bold tracking-[0.3em] text-white shadow-inner">
                    P A N T A L L A
                </div>


                {{-- ==================================== --}}
                {{-- 7. FORMULARIO DE SELECCIÓN           --}}
                {{-- ==================================== --}}

                <form
                    method="GET"
                    action="{{ route('resumen') }}">

                    {{-- Identificador de la función --}}
                    <input
                        type="hidden"
                        name="funcion_id"
                        value="{{ $funcion->id }}">


                    {{-- ==================================== --}}
                    {{-- 8. GENERACIÓN DE FILAS Y COLUMNAS    --}}
                    {{-- ==================================== --}}

                    <div class="space-y-3">

                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $indice => $fila)

                        {{-- Verifica las filas de la sala --}}
                        @if ($indice < $funcion->sala->filas)

                            <div class="flex items-center justify-center gap-2">

                                {{-- Letra de la fila --}}
                                <span class="w-6 text-center text-sm font-bold text-[#102A36]">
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

                                    <span class="flex w-14 items-center justify-center rounded bg-gray-400 py-2 text-xs text-white cursor-not-allowed" title="Asiento no disponible">
                                        {{ $columna }}
                                    </span>


                                    {{-- ASIENTO DISPONIBLE --}}
                                    @else

                                    <label class="flex w-14 items-center justify-center rounded border border-[#0F9BA8] bg-white py-2 text-xs text-[#102A36] cursor-pointer transition hover:bg-[#0F9BA8] hover:text-white">

                                        <input
                                            type="checkbox"
                                            name="asientos[]"
                                            value="{{ $asiento }}"
                                            class="mr-1 cursor-pointer">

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

                    <div class="mt-8 flex justify-center gap-6 text-xs text-gray-600">
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded border border-[#0F9BA8] bg-white"></div>
                            <span>Disponible</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded bg-[#0F9BA8]"></div>
                            <span>Seleccionado</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-4 w-4 rounded bg-gray-400"></div>
                            <span>Ocupado</span>
                        </div>
                    </div>


                    {{-- ==================================== --}}
                    {{-- 10. CONTINUAR AL CARRITO             --}}
                    {{-- ==================================== --}}

                    <button
                        type="submit"
                        class="mt-8 block w-full rounded-lg bg-[#F28C45] px-4 py-3 font-bold text-white transition hover:bg-[#E67832] shadow-md">
                        Continuar al carrito
                    </button>

                </form>

            </section>


            {{-- ==================================== --}}
            {{-- 11. INFORMACIÓN DE LA FUNCIÓN         --}}
            {{-- ==================================== --}}

            <aside class="rounded-lg bg-white p-6 shadow-md h-fit">

                <h2 class="mb-5 text-xl font-bold text-[#102A36]">
                    Tu función
                </h2>


                <p class="mb-2 text-[#214653]">
                    <strong class="text-[#102A36]">Película:</strong>
                    {{ $funcion->pelicula->titulo }}
                </p>


                <p class="mb-2 text-[#214653]">
                    <strong class="text-[#102A36]">Sala:</strong>
                    {{ $funcion->sala->nombre_sala }}
                </p>


                <p class="mb-2 text-[#214653]">
                    <strong class="text-[#102A36]">Fecha:</strong>
                    {{ $funcion->fecha }}
                </p>


                <p class="mb-2 text-[#214653]">
                    <strong class="text-[#102A36]">Hora:</strong>
                    {{ $funcion->hora_inicio }}
                </p>


                <p class="mb-4 text-[#214653]">
                    <strong class="text-[#102A36]">Por entrada:</strong>
                    S/ {{ number_format($funcion->precio_entrada, 2) }}
                </p>


                <p class="text-sm text-gray-500 border-t pt-4 mt-2">
                    El total se calculará al continuar
                    con las butacas seleccionadas.
                </p>


                {{-- Regresa a seleccionar funciones --}}
                <a
                    href="{{ route('funciones', $funcion->pelicula_id) }}"
                    class="mt-6 block rounded-lg border-2 border-[#214653] px-4 py-3 text-center font-bold text-[#214653] transition hover:bg-[#214653] hover:text-white">
                    Volver a funciones
                </a>

            </aside>

        </div>

    </main>

</x-layout-cinetec>