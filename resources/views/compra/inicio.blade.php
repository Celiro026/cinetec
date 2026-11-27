<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. SECCIÓN PRINCIPAL: PREVENTA + CARRUSEL     --}}
    {{-- ============================================ --}}

    <section class="bg-petroleo px-6 py-10 text-white"
         style="background-image: linear-gradient(rgba(16, 42, 54, 0.88), rgba(16, 42, 54, 0.88)), url('{{ asset('img/fondo.png') }}');
                background-size: auto, 420px;">

        {{-- Contenedor principal: texto a la izquierda, carrusel a la derecha --}}
        <div class="mx-auto grid max-w-6xl items-center gap-8 lg:grid-cols-2">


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
            {{-- 3. CARRUSEL DE IMÁGENES               --}}
            {{-- Lee las imágenes de public/img/banners --}}
            {{-- ==================================== --}}

            <div class="w-full max-w-xl justify-self-center lg:justify-self-end">
                <x-carrusel-banners />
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
                            src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
                            alt="{{ $pelicula->titulo }}"
                            class="aspect-[2/3] w-full object-cover"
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