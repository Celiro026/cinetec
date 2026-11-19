
{{-- LABORATORIO 10: Vista Blade y estilos de CineTec --}}
{{-- LABORATORIO 12: Datos de funciones y asientos --}}
{{-- LABORATORIO 13: Formulario GET --}}
{{-- CINETEC: Paso 2 - Selección de asientos --}}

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


        {{-- ============================================ --}}
        {{-- 3. INDICADOR DE PROGRESO                    --}}
        {{-- ETAPA ACTUAL: ASIENTOS                      --}}
        {{-- ============================================ --}}

        <div class="mb-8 flex flex-wrap items-center gap-3 text-sm font-semibold">

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                1. Película y función
            </span>

            <span class="rounded-full bg-marca px-4 py-2 text-white shadow-sm">
                2. Asientos
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                3. Confitería
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                4. Carrito
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                5. Pago
            </span>

        </div>


        {{-- ============================================ --}}
        {{-- 4. MENSAJES DE ERROR                         --}}
        {{-- ============================================ --}}

        @if (session('error'))

            <div class="mb-5 rounded-lg border border-red-200 bg-red-100 p-4 text-red-700">
                {{ session('error') }}
            </div>

        @endif

        @if ($errors->any())

            <div class="mb-5 rounded-lg border border-red-200 bg-red-100 p-4 text-red-700">
                Selecciona al menos un asiento válido para continuar.
            </div>

        @endif


        {{-- ============================================ --}}
        {{-- 5. DISTRIBUCIÓN DE LA PÁGINA                 --}}
        {{-- ============================================ --}}

        <div class="grid gap-5 md:grid-cols-3">


            {{-- ======================================== --}}
            {{-- 6. MAPA DE ASIENTOS                       --}}
            {{-- ======================================== --}}

            <section class="rounded-xl bg-white p-6 shadow-md md:col-span-2">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Mapa de la sala
                </h2>


                {{-- Pantalla del cine --}}
                <div class="mb-8 rounded-lg bg-blue-100 p-3 text-center text-xs font-bold tracking-widest text-blue-700">
                    P A N T A L L A
                </div>


                {{-- ==================================== --}}
                {{-- 7. FORMULARIO DE SELECCIÓN           --}}
                {{-- ==================================== --}}

                <form
                    method="GET"
                    action="{{ route('compra.confiteria') }}"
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

                    <div class="space-y-3">

                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $indice => $fila)

                            @if ($indice < $funcion->sala->filas)

                                <div class="flex items-center justify-center gap-2">

                                    {{-- Letra de la fila --}}
                                    <span class="w-6 text-center text-sm font-semibold text-gray-600">
                                        {{ $fila }}
                                    </span>


                                    {{-- Recorre las columnas --}}
                                    @foreach ([1, 2, 3, 4, 5, 6, 7, 8] as $columna)

                                        @if ($columna <= $funcion->sala->columnas)

                                            @php
                                                $asiento = $fila . $columna;
                                            @endphp


                                            {{-- ASIENTO OCUPADO --}}
                                            @if (in_array($asiento, $ocupados))

                                                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-400 text-xs font-semibold text-white">
                                                    {{ $columna }}
                                                </span>


                                            {{-- ASIENTO DISPONIBLE --}}
                                            @else

                                                <label class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg border border-marca bg-blue-50 text-xs font-semibold text-petroleo transition hover:bg-blue-100">

                                                    <input
                                                        type="checkbox"
                                                        name="asientos[]"
                                                        value="{{ $asiento }}"
                                                        class="sr-only peer"
                                                    >

                                                    <span class="peer-checked:rounded-lg peer-checked:bg-marca peer-checked:text-white">
                                                        {{ $columna }}
                                                    </span>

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

                    <div class="mt-7 flex flex-wrap justify-center gap-5 text-xs text-gray-600">

                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded border border-marca bg-blue-50"></span>
                            Disponible
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded bg-gray-400"></span>
                            Ocupado
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded bg-marca"></span>
                            Seleccionado
                        </div>

                    </div>


                    {{-- ==================================== --}}
                    {{-- 10. BOTÓN SIGUIENTE                 --}}
                    {{-- ==================================== --}}

                    <button
                        type="submit"
                        class="mt-8 block w-full rounded-lg bg-marca px-4 py-3 font-bold text-white shadow-sm transition hover:opacity-90"
                    >
                        Siguiente: Confitería →
                    </button>

                    <p class="mt-3 text-center text-xs text-gray-500">
                        En el siguiente paso podrás elegir productos de confitería o continuar sin comprarlos.
                    </p>

                </form>

            </section>


            {{-- ======================================== --}}
            {{-- 11. INFORMACIÓN DE LA FUNCIÓN             --}}
            {{-- ======================================== --}}

            <aside class="h-fit rounded-xl bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Tu función
                </h2>


                <p class="mb-3">
                    <strong>Película:</strong><br>
                    {{ $funcion->pelicula->titulo }}
                </p>


                <p class="mb-3">
                    <strong>Sala:</strong><br>
                    {{ $funcion->sala->nombre_sala }}
                </p>


                <p class="mb-3">
                    <strong>Fecha:</strong><br>
                    {{ $funcion->fecha }}
                </p>


                <p class="mb-3">
                    <strong>Hora:</strong><br>
                    {{ $funcion->hora_inicio }}
                </p>


                <p class="mb-5">
                    <strong>Por entrada:</strong><br>
                    S/ {{ number_format($funcion->precio_entrada, 2) }}
                </p>


                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                    El importe total se calculará considerando los asientos seleccionados y los productos de confitería que desees comprar.
                </div>


                {{-- Regresar a seleccionar funciones --}}
                <a
                    href="{{ route('funciones', $funcion->pelicula_id) }}"
                    class="mt-5 block rounded-lg border border-marca px-4 py-3 text-center font-bold text-marca transition hover:bg-blue-50"
                >
                    ← Volver a funciones
                </a>

            </aside>

        </div>

    </main>

</x-layout-cinetec>
