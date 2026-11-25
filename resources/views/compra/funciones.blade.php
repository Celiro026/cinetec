
{{-- LABORATORIO 10: Vista Blade y estilos de CineTec --}}
{{-- LABORATORIO 12: Consultas Eloquent realizadas en el controlador --}}
{{-- LABORATORIO 13: Formularios GET para seleccionar funciones --}}

<x-layout-cinetec>

    {{-- Encabezado azul petróleo --}}
    <header class="bg-[#102A36] px-6 py-6 text-white">

        <div class="mx-auto max-w-6xl">

            <h1 class="text-3xl font-bold">
                {{ $pelicula->titulo }}
            </h1>

            <p>
                Consulta la información y selecciona tu función.
            </p>

        </div>

    </header>


    {{-- ============================================ --}}
    {{-- 2. CONTENIDO PRINCIPAL                        --}}
    {{-- ============================================ --}}

    <main class="mx-auto max-w-6xl px-6 py-8">


        {{-- ======================================== --}}
        {{-- 3. INDICADOR DE PROGRESO                 --}}
        {{-- ETAPA ACTUAL: PELÍCULA Y FUNCIÓN         --}}
        {{-- ======================================== --}}


        {{-- INDICADOR DE PROGRESO DE COMPRA --}}
        <div class="mb-6 flex flex-wrap gap-3 text-sm font-semibold">

            {{-- PASO 1: Película y función (ACTIVO) --}}
            <span class="rounded-full bg-[#102A36] px-4 py-2 text-white shadow-sm">
                1. Película y función
            </span>

            {{-- PASO 2: Selección de asientos --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                2. Asientos
            </span>

            {{-- PASO 3: Selección de confitería --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                3. Confitería
            </span>

            {{-- PASO 4: Resumen del carrito --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                4. Carrito
            </span>

            {{-- PASO 5: Pago --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                5. Pago
            </span>

        </div>



        {{-- ======================================== --}}
        {{-- 4. DISTRIBUCIÓN DE LA PÁGINA             --}}
        {{-- ======================================== --}}

        <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-2">


            {{-- ==================================== --}}
            {{-- 5. PANEL IZQUIERDO: PELÍCULA          --}}
            {{-- ==================================== --}}

            <section class="rounded-lg bg-white p-6 shadow-md">

                {{-- Póster de la película --}}
                @if ($pelicula->imagen_poster)

                    <img
    src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
    alt="{{ $pelicula->titulo }}"
    class="aspect-[2/3] w-full object-cover"
>

                @else

                    {{-- Espacio reservado cuando no hay póster --}}
                    <div class="h-96 w-full bg-petroleo">
                    </div>

                @endif


                {{-- Nombre de la película --}}
                <h2 class="mt-4 text-xl font-bold text-petroleo">
                    {{ $pelicula->titulo }}
                </h2>


                {{-- Información de la película --}}
                <div class="mt-4 space-y-2 text-sm text-gray-600">

                    <p>
                        <strong>Género:</strong>
                        {{ $pelicula->genero }}
                    </p>

                    <p>
                        <strong>Duración:</strong>
                        {{ $pelicula->duracion }} minutos
                    </p>

                    <p>
                        <strong>Clasificación:</strong>
                        {{ $pelicula->clasificacion }}
                    </p>

                </div>


                {{-- Sinopsis --}}
                <p class="mt-5 text-sm leading-relaxed text-gray-600">
                    {{ $pelicula->sinopsis }}
                </p>

            </section>


            {{-- ==================================== --}}
            {{-- 6. PANEL DERECHO: SELECCIÓN          --}}
            {{-- ==================================== --}}

            <section class="rounded-lg bg-white p-6 shadow-md">

                <h2 class="mb-6 text-2xl font-bold text-petroleo">
                    Selecciona tu función
                </h2>


                {{-- ================================= --}}
                {{-- 7. FORMULARIO PARA ELEGIR FECHA    --}}
                {{-- LABORATORIO 13: MÉTODO GET        --}}
                {{-- ================================= --}}

                <form
                    method="GET"
                    action="{{ route('funciones', $pelicula->id) }}"
                >

                    <label
                        for="fecha"
                        class="mb-2 block text-sm font-semibold text-petroleo"
                    >
                        Fecha
                    </label>



                    {{-- Actualizar automáticamente los horarios al cambiar la fecha --}}
                    <select
                        id="fecha"
                        name="fecha"
                        onchange="this.form.submit()"
                        class="w-full rounded-lg border border-gray-300 bg-crema px-4 py-3 text-petroleo"
                    >


                        @forelse ($fechas as $fecha)

                            <option
                                value="{{ $fecha }}"
                                @if ($fechaSeleccionada == $fecha)
                                    selected
                                @endif
                            >
                                {{ $fecha }}
                            </option>

                        @empty

                            <option value="">
                                No hay fechas disponibles
                            </option>

                        @endforelse

                    </select>


                </form>


                {{-- ================================= --}}
                {{-- 8. MENSAJES DE ERROR              --}}
                {{-- ================================= --}}

                @if (session('error'))

                    <p class="mt-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
                        {{ session('error') }}
                    </p>

                @endif


                {{-- ================================= --}}
                {{-- 9. FORMULARIO PARA ELEGIR HORARIO --}}
                {{-- ================================= --}}

                <form
                    method="GET"
                    action="{{ route('funciones', $pelicula->id) }}"
                    class="mt-6"
                >

                    {{-- Conserva la fecha seleccionada --}}
                    <input
                        type="hidden"
                        name="fecha"
                        value="{{ $fechaSeleccionada }}"
                    >


                    <h3 class="mb-3 text-sm font-semibold text-petroleo">
                        Horario
                    </h3>


                    {{-- Cajas de horarios disponibles --}}
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">

                        @forelse ($funciones as $funcion)

                            {{-- Cada opción corresponde a una función de MySQL --}}
                            <label class="rounded-lg border border-gray-300 bg-crema px-3 py-3 text-center text-sm text-petroleo">

                                <input
                                    type="radio"
                                    name="funcion_id"
                                    value="{{ $funcion->id }}"
                                    class="mr-1 accent-[#102A36]"
                                    required
                                >

                                <span class="font-semibold">
                                    {{ $funcion->hora_inicio }}
                                </span>

                            </label>

                        @empty

                            <p class="text-sm text-gray-600">
                                No existen horarios para esta fecha.
                            </p>

                        @endforelse

                    </div>


                    {{-- ================================= --}}
                    {{-- 10. BOTÓN PARA ELEGIR ASIENTOS  --}}
                    {{-- ================================= --}}

                    @if ($funciones->isNotEmpty())

                        <button
                            type="submit"
                            class="mt-6 w-full rounded-lg bg-[#102A36] px-5 py-3 font-semibold text-white hover:bg-[#214653]"
                        >
                            Elegir asientos →
                        </button>

                    @endif

                </form>


                {{-- Información adicional --}}
                <p class="mt-4 text-xs text-gray-500">
                    Las fechas y horarios corresponden a las
                    funciones registradas en CineTec.
                </p>

            </section>

        </div>

    </main>

</x-layout-cinetec>
