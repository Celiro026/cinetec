
{{-- CINETEC: Paso 2 - Selección de asientos --}}

<x-layout-cinetec>

    {{-- 1. ENCABEZADO --}}
   {{-- Encabezado azul petróleo de CineTec --}}
    <header class="bg-[#102A36] px-6 py-6 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">
                Selecciona tus asientos
            </h1>

            <p class="mt-2">
                Elige los asientos disponibles para tu función.
            </p>
        </div>
    </header>

    {{-- 2. CONTENIDO PRINCIPAL --}}
    <main class="mx-auto max-w-6xl px-6 py-8">

        {{-- 3. INDICADOR DE PROGRESO --}}
        <div class="mb-8 flex flex-wrap items-center gap-3 text-sm font-semibold">

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                1. Película y función
            </span>

            {{-- PASO 2: Selección de asientos (ACTIVO) --}}
            <span class="rounded-full bg-[#102A36] px-4 py-2 text-white shadow-sm">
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

        {{-- 4. MENSAJES --}}
        @if (session('error'))
            <div class="mb-5 rounded-lg border border-red-200 bg-red-100 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-100 p-4 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 5. DISTRIBUCIÓN --}}
        <div class="grid gap-5 md:grid-cols-3">

            {{-- 6. MAPA DE ASIENTOS --}}
            <section class="rounded-xl bg-white p-6 shadow-md md:col-span-2">

                <h2 class="mb-5 text-xl font-bold text-[#102A36]">
                    Mapa de la sala
                </h2>

                {{-- Pantalla --}}
                <div class="mb-8 rounded-lg bg-[#214653] p-3 text-center text-sm font-bold tracking-[0.3em] text-white shadow-inner">
                    P A N T A L L A
                </div>

                {{-- 7. FORMULARIO DE SELECCIÓN --}}
                <form method="GET" action="{{ route('compra.confiteria') }}">

                    {{-- Identificador de función --}}
                    <input
                        type="hidden"
                        name="funcion_id"
                        value="{{ $funcion->id }}"
                    >

                    {{-- 8. FILAS Y COLUMNAS --}}
                    <div class="space-y-3">

                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $indice => $fila)

                            @if ($indice < $funcion->sala->filas)

                                <div class="flex items-center justify-center gap-2">

                                    {{-- Letra de fila --}}
                                    <span class="w-6 text-center text-sm font-bold text-[#102A36]">
                                        {{ $fila }}
                                    </span>

                                    {{-- Columnas --}}
                                    @foreach ([1, 2, 3, 4, 5, 6, 7, 8] as $columna)

                                        @if ($columna <= $funcion->sala->columnas)

                                            @php
                                                $asiento = $fila . $columna;
                                            @endphp

                                            {{-- ASIENTO OCUPADO --}}
                                            @if (in_array($asiento, $ocupados))

                                                <span
                                                    class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-lg bg-gray-400 text-xs font-semibold text-white"
                                                    title="Asiento no disponible">
                                                    {{ $columna }}
                                                </span>

                                            {{-- ASIENTO DISPONIBLE --}}
                                            @else

                                                <label class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg border border-[#0F9BA8] bg-blue-50 text-xs font-semibold text-[#102A36] transition hover:bg-blue-100">

                                                    <input
                                                        type="checkbox"
                                                        name="asientos[]"
                                                        value="{{ $asiento }}"
                                                        class="sr-only peer"
                                                    >

                                                    <span class="flex h-full w-full items-center justify-center rounded-lg peer-checked:bg-[#0F9BA8] peer-checked:text-white">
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

                    {{-- 9. LEYENDA --}}
                    <div class="mt-7 flex flex-wrap justify-center gap-5 text-xs text-gray-600">

                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded border border-[#0F9BA8] bg-blue-50"></span>
                            Disponible
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded bg-gray-400"></span>
                            Ocupado
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded bg-[#0F9BA8]"></span>
                            Seleccionado
                        </div>

                    </div>

                    {{-- 10. BOTÓN SIGUIENTE --}}
                    <button
                        type="submit"
                        class="mt-8 block w-full rounded-lg bg-[#F28C45] px-4 py-3 font-bold text-white shadow-md transition hover:bg-[#E67832]">
                        Siguiente: Confitería →
                    </button>

                    <p class="mt-3 text-center text-xs text-gray-500">
                        En el siguiente paso podrás elegir productos de confitería o continuar sin comprarlos.
                    </p>

                </form>

            </section>

            {{-- 11. INFORMACIÓN DE LA FUNCIÓN --}}
            <aside class="h-fit rounded-xl bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-[#102A36]">
                    Tu función
                </h2>

                <p class="mb-3 text-[#214653]">
                    <strong class="text-[#102A36]">Película:</strong><br>
                    {{ $funcion->pelicula->titulo }}
                </p>

                <p class="mb-3 text-[#214653]">
                    <strong class="text-[#102A36]">Sala:</strong><br>
                    {{ $funcion->sala->nombre_sala }}
                </p>

                <p class="mb-3 text-[#214653]">
                    <strong class="text-[#102A36]">Fecha:</strong><br>
                    {{ $funcion->fecha }}
                </p>

                <p class="mb-3 text-[#214653]">
                    <strong class="text-[#102A36]">Hora:</strong><br>
                    {{ $funcion->hora_inicio }}
                </p>

                <p class="mb-5 text-[#214653]">
                    <strong class="text-[#102A36]">Por entrada:</strong><br>
                    S/ {{ number_format($funcion->precio_entrada, 2) }}
                </p>

                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                    El importe total se calculará considerando los asientos seleccionados y los productos de confitería que desees comprar.
                </div>

                {{-- Regresar a funciones --}}
                <a
                    href="{{ route('funciones', $funcion->pelicula_id) }}"
                    class="mt-5 block rounded-lg border border-[#214653] px-4 py-3 text-center font-bold text-[#214653] transition hover:bg-[#214653] hover:text-white">
                    ← Volver a funciones
                </a>

            </aside>

        </div>

    </main>

</x-layout-cinetec>
