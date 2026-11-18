
{{-- LABORATORIO 10: Vista Blade utilizando el layout de CineTec --}}
<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. ENCABEZADO DE LA PÁGINA                    --}}
    {{-- ============================================ --}}

    <header class="bg-marca px-6 py-6 text-white">

        <div class="mx-auto max-w-6xl">

            <h1 class="text-3xl font-bold">
                Cartelera
            </h1>

            <p>
                Descubre las películas y elige la función que quieres disfrutar.
            </p>

        </div>

    </header>


    {{-- ============================================ --}}
    {{-- 2. CONTENIDO PRINCIPAL                        --}}
    {{-- ============================================ --}}

    <main class="mx-auto max-w-6xl px-6 py-8">


        {{-- ======================================== --}}
        {{-- 3. FORMULARIO DE BÚSQUEDA                --}}
        {{-- LABORATORIO 13: FORMULARIOS GET          --}}
        {{-- ======================================== --}}

        <form
            method="GET"
            action="{{ route('cartelera') }}"
            class="mb-6 flex gap-2"
        >

            {{-- Campo para introducir el nombre de la película --}}
            <input
                type="text"
                name="buscar"
                value="{{ $buscar }}"
                placeholder="Buscar película..."
                class="rounded border bg-white px-4 py-2"
            >


            {{-- Envía el término de búsqueda al controlador --}}
            <button
                type="submit"
                class="rounded bg-marca px-5 py-2 font-bold text-white"
            >
                Buscar
            </button>

        </form>


        {{-- ======================================== --}}
        {{-- 4. DISTRIBUCIÓN DE PELÍCULAS             --}}
        {{-- ======================================== --}}

        <div class="grid gap-5 md:grid-cols-3">


            {{-- ==================================== --}}
            {{-- 5. RECORRIDO DE PELÍCULAS            --}}
            {{-- LABORATORIO 10: @forelse             --}}
            {{-- ==================================== --}}

            @forelse ($peliculas as $pelicula)

                {{-- Tarjeta individual de cada película --}}
                <article class="overflow-hidden rounded-lg bg-white shadow-md">


                    {{-- ================================= --}}
                    {{-- 6. PÓSTER DE LA PELÍCULA          --}}
                    {{-- ================================= --}}

                    {{-- Comprueba si existe una imagen registrada --}}
                    @if ($pelicula->imagen_poster)

                        <img
                            src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
                            alt="{{ $pelicula->titulo }}"
                            class="aspect-[2/3] w-full object-cover"
                        >

                    @else

                        {{-- Imagen de respaldo cuando no hay póster --}}
                        <div class="h-64 bg-petroleo">
                        </div>

                    @endif


                    {{-- ================================= --}}
                    {{-- 7. INFORMACIÓN DE LA PELÍCULA     --}}
                    {{-- ================================= --}}

                    <div class="p-5">

                        {{-- Nombre de la película --}}
                        <h2 class="text-lg font-bold text-petroleo">
                            {{ $pelicula->titulo }}
                        </h2>


                        {{-- Género, duración y clasificación --}}
                        <p class="mt-2 text-sm text-gray-600">

                            {{ $pelicula->genero }}
                            ·
                            {{ $pelicula->duracion }} min
                            ·
                            {{ $pelicula->clasificacion }}

                        </p>


                        {{-- Sinopsis --}}
                        <p class="mt-3 text-sm text-gray-600">
                            {{ $pelicula->sinopsis }}
                        </p>


                        {{-- ================================= --}}
                        {{-- 8. BOTÓN PARA VER FUNCIONES      --}}
                        {{-- ================================= --}}

                        <a
                            href="{{ route('funciones', $pelicula->id) }}"
                            class="mt-4 block rounded bg-marca px-4 py-3 text-center font-bold text-white"
                        >
                            Ver horarios y salas
                        </a>

                    </div>

                </article>

            @empty

                {{-- Mensaje cuando no hay películas registradas o encontradas --}}
                <p>
                    No se encontraron películas.
                </p>

            @endforelse

        </div>

    </main>

</x-layout-cinetec>
