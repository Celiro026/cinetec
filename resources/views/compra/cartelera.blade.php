<x-layout-cinetec>
    {{-- ============================================ --}}
    {{-- 1. ENCABEZADO DE LA PÁGINA                    --}}
    {{-- ============================================ --}}

    <header class="bg-petroleo px-6 py-6 text-white">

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


                {{-- BUSCADOR --}}
        <form
            method="GET"
            action="{{ route('cartelera') }}"
            class="mb-6 flex flex-col gap-3 sm:flex-row"
        >

            <div class="relative flex-1">

                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>
                </span>

                <input
                    type="text"
                    name="buscar"
                    value="{{ $buscar }}"
                    placeholder="Buscar película..."
                    class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-12 pr-4 text-sm outline-none transition focus:border-[#F28C45] focus:ring-2 focus:ring-[#F28C45]/20"
                >

            </div>

            {{-- Conserva el género elegido al buscar --}}
            @if ($genero)
                <input type="hidden" name="genero" value="{{ $genero }}">
            @endif

            <button
                type="submit"
                class="rounded-xl bg-[#F28C45] px-7 py-3 font-bold text-[#102A36] transition hover:bg-[#E67832]"
            >
                Buscar
            </button>

        </form>


        {{-- GÉNEROS --}}
        <section class="mb-8">

            <h3 class="mb-3 text-lg font-bold text-[#102A36]">
                Géneros
            </h3>

            <div class="flex flex-wrap gap-3">

                {{-- Todos los géneros --}}
                <a
                    href="{{ route('cartelera', ['buscar' => $buscar]) }}"
                    class="rounded-xl border px-5 py-3 text-sm font-semibold transition
                    {{ ! $genero ? 'border-[#102A36] bg-[#102A36] text-white' : 'border-gray-200 bg-white text-[#214653] hover:border-[#F28C45]' }}"
                >
                     Todos
                </a>

                {{-- Géneros de las películas activas --}}
                @foreach ($generos as $g)

                    <a
                        href="{{ route('cartelera', ['genero' => $g, 'buscar' => $buscar]) }}"
                        class="rounded-xl border px-5 py-3 text-sm font-semibold transition
                        {{ $genero === $g ? 'border-[#102A36] bg-[#102A36] text-white' : 'border-gray-200 bg-white text-[#214653] hover:border-[#F28C45]' }}"
                    >
                        {{ $g }}
                    </a>

                @endforeach

            </div>

        </section>


        {{-- ======================================== --}}
        {{-- 4. DISTRIBUCIÓN DE PELÍCULAS             --}}
        {{-- ======================================== --}}

        <div class="grid gap-5 md:grid-cols-3">


            {{-- ==================================== --}}
            {{-- 5. RECORRIDO DE PELÍCULAS            --}}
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
