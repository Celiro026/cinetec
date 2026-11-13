
{{-- LABORATORIO 10: Vista Blade y estilos de CineTec --}}
{{-- LABORATORIO 12: Películas consultadas mediante Eloquent en el controlador --}}
{{-- La navegación superior será integrada por la compañera responsable del encabezado --}}

<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. SECCIÓN PRINCIPAL: PREVENTA                --}}
    {{-- ============================================ --}}

    <section class="bg-petroleo px-6 py-10 text-white">

        {{-- Contenedor principal de la sección --}}
        <div class="mx-auto grid max-w-6xl items-center gap-6 lg:grid-cols-3">


            {{-- ==================================== --}}
            {{-- 2. INFORMACIÓN DE PREVENTA            --}}
            {{-- ==================================== --}}

            <div>

                {{-- Etiqueta promocional --}}
                <span class="rounded bg-naranja px-4 py-2 text-xs font-bold">
                    PREVENTA
                </span>


                {{-- Títulos principales --}}
                <h1 class="mt-6 text-4xl font-bold">
                    PREVENTA
                </h1>

                <h2 class="text-4xl font-bold text-naranja">
                    ACTIVA
                </h2>


                {{-- Descripción de la promoción --}}
                <p class="mt-5 text-sm">
                    Descubre las mejores películas y disfruta
                    de una experiencia inolvidable en CineTec.
                </p>


                {{-- Botón para acceder a la cartelera --}}
                <a
                    href="{{ route('cartelera') }}"
                    class="mt-6 inline-block rounded-full bg-naranja px-6 py-3 font-bold"
                >
                    VER CARTELERA
                </a>

            </div>


            {{-- ==================================== --}}
            {{-- 3. PELÍCULAS DESTACADAS EN PREVENTA    --}}
            {{-- ==================================== --}}

            <div class="grid gap-3 sm:grid-cols-3 lg:col-span-2">

                {{-- Recorre las películas enviadas desde el controlador --}}
                @foreach ($peliculas as $pelicula)

                    {{-- Tarjeta de película destacada --}}
                    <a
                        href="{{ route('funciones', $pelicula->id) }}"
                        class="rounded border-2 border-white p-2"
                    >

                        {{-- Comprueba si la película tiene un póster registrado --}}
                        @if ($pelicula->imagen_poster)

                            <img
                                src="{{ asset('img/peliculas/' . $pelicula->imagen_poster) }}"
                                alt="{{ $pelicula->titulo }}"
                                class="h-44 w-full object-cover"
                            >

                        @else

                            {{-- Espacio reservado cuando no existe un póster --}}
                            <div class="h-44 bg-azul-grisaceo">
                            </div>

                        @endif


                        {{-- Nombre de la película --}}
                        <p class="mt-2 font-bold">
                            {{ $pelicula->titulo }}
                        </p>


                        {{-- Texto para acceder a sus funciones --}}
                        <span class="mt-2 block rounded bg-naranja px-3 py-2 text-center text-xs font-bold">
                            VER FUNCIONES
                        </span>

                    </a>

                @endforeach

            </div>

        </div>

    </section>


    {{-- ============================================ --}}
    {{-- 4. CONTENIDO PRINCIPAL: CARTELERA             --}}
    {{-- ============================================ --}}

    <main class="mx-auto max-w-6xl px-6 py-10">

        {{-- Título de la sección --}}
        <h2 class="mb-7 text-center text-2xl font-bold text-petroleo">
            EN CARTELERA
        </h2>


        {{-- ======================================== --}}
        {{-- 5. DISTRIBUCIÓN DE PELÍCULAS             --}}
        {{-- ======================================== --}}

        <div class="grid gap-5 md:grid-cols-3">


            {{-- Recorre las películas registradas --}}
            @forelse ($peliculas as $pelicula)

                {{-- Tarjeta de cada película --}}
                <article class="overflow-hidden rounded-lg bg-white shadow-md">


                    {{-- ================================= --}}
                    {{-- 6. IMAGEN DE LA PELÍCULA          --}}
                    {{-- ================================= --}}

                    {{-- Comprueba si existe un póster registrado --}}
                    @if ($pelicula->imagen_poster)

                        <img
                            src="{{ asset('img/peliculas/' . $pelicula->imagen_poster) }}"
                            alt="{{ $pelicula->titulo }}"
                            class="h-64 w-full object-cover"
                        >

                    @else

                        {{-- Imagen de respaldo --}}
                        <div class="h-64 bg-petroleo">
                        </div>

                    @endif


                    {{-- ================================= --}}
                    {{-- 7. INFORMACIÓN DE LA PELÍCULA     --}}
                    {{-- ================================= --}}

                    <div class="p-5">

                        {{-- Título de la película --}}
                        <h3 class="text-lg font-bold text-petroleo">
                            {{ $pelicula->titulo }}
                        </h3>


                        {{-- Género, duración y clasificación --}}
                        <p class="mt-2 text-sm text-gray-600">

                            {{ $pelicula->genero }}
                            ·
                            {{ $pelicula->duracion }} min
                            ·
                            {{ $pelicula->clasificacion }}

                        </p>


                        {{-- Sinopsis de la película --}}
                        <p class="mt-3 text-sm text-gray-600">
                            {{ $pelicula->sinopsis }}
                        </p>


                        {{-- ================================= --}}
                        {{-- 8. BOTÓN PARA VER FUNCIONES      --}}
                        {{-- ================================= --}}

                        <a
                            href="{{ route('funciones', $pelicula->id) }}"
                            class="mt-5 block rounded bg-marca px-4 py-3 text-center font-bold text-white"
                        >
                            Ver horarios y salas
                        </a>

                    </div>

                </article>

            @empty

                {{-- Mensaje si no existen películas registradas --}}
                <p>
                    No hay películas registradas.
                </p>

            @endforelse

        </div>


        {{-- ======================================== --}}
        {{-- 9. BOTÓN PARA VER TODA LA CARTELERA       --}}
        {{-- ======================================== --}}

        <a
            href="{{ route('cartelera') }}"
            class="mt-6 block rounded bg-azul-grisaceo px-4 py-3 text-center font-bold text-white"
        >
            Ver cartelera completa
        </a>

    </main>

</x-layout-cinetec>
