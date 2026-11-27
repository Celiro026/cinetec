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

        <div class="grid gap-6 md:grid-cols-3">


            {{-- ==================================== --}}
            {{-- 5. RECORRIDO DE PELÍCULAS            --}}
            {{-- ==================================== --}}

            @forelse ($peliculas as $pelicula)

                @php
                    $clasificacion = strtoupper(trim($pelicula->clasificacion ?? 'APT'));
                    $badgeColor = match(true) {
                        str_contains($clasificacion, '18') => 'bg-[#D9383A] text-white',
                        str_contains($clasificacion, '14') => 'bg-[#E5B822] text-[#102A36]',
                        default => 'bg-[#38B261] text-white',
                    };
                @endphp

                {{-- Tarjeta individual de cada película --}}
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-lg">


                    {{-- ================================= --}}
                    {{-- 6. PÓSTER DE LA PELÍCULA + BADGE  --}}
                    {{-- ================================= --}}

                    <div class="relative aspect-[2/3] w-full overflow-hidden bg-petroleo">

                        @if ($pelicula->imagen_poster)
                            <img
                                src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
                                alt="{{ $pelicula->titulo }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-petroleo text-white/50">
                                Sin imagen
                            </div>
                        @endif

                        {{-- Etiqueta flotante de clasificación (APT, +14, +18) --}}
                        <span class="absolute top-3 right-3 rounded-full px-3 py-1 text-xs font-extrabold shadow-md {{ $badgeColor }}">
                            {{ $clasificacion }}
                        </span>

                    </div>


                    {{-- ================================= --}}
                    {{-- 7. INFORMACIÓN DE LA PELÍCULA     --}}
                    {{-- ================================= --}}

                    <div class="flex flex-1 flex-col justify-between p-5">

                        <div>
                            {{-- Nombre de la película --}}
                            <h2 class="text-lg font-bold text-[#102A36]">
                                {{ $pelicula->titulo }}
                            </h2>

                            {{-- Género y duración --}}
                            <p class="mt-1.5 text-sm text-gray-500">
                                {{ $pelicula->genero }} · {{ $pelicula->duracion }} min
                            </p>
                        </div>


                        {{-- ================================= --}}
                        {{-- 8. BOTÓN PARA VER FUNCIONES      --}}
                        {{-- ================================= --}}

                        <a
                            href="{{ route('funciones', $pelicula->id) }}"
                            class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl border border-[#D97724] bg-[#FFFDF9] px-4 py-3 text-sm font-bold text-[#B85F25] transition duration-200 hover:bg-[#F28C45] hover:text-[#102A36]"
                        >
                            {{-- Icono de ticket --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>

                            <span>Ver funciones</span>
                        </a>

                    </div>

                </article>

            @empty

                {{-- Mensaje cuando no hay películas registradas o encontradas --}}
                <p class="col-span-full text-center text-gray-500">
                    No se encontraron películas.
                </p>

            @endforelse

        </div>

    </main>

</x-layout-cinetec>