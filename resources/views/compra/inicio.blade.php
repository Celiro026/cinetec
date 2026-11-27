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
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F28C45]/15 text-2xl text-[#F28C45]">
                    🎬
                </span>
                <h2 class="text-2xl font-extrabold text-[#102A36] sm:text-3xl">
                    En Cartelera
                </h2>
            </div>

        </div>


        {{-- ======================================== --}}
        {{-- 5. DISTRIBUCIÓN DE PELÍCULAS (3 COLUMNAS) --}}
        {{-- ======================================== --}}

        <div class="grid gap-6 md:grid-cols-3">


            {{-- Recorre las películas registradas --}}
            @forelse ($peliculas as $pelicula)

                @php
                    $clasificacion = strtoupper(trim($pelicula->clasificacion ?? 'APT'));
                    $badgeColor = match(true) {
                        str_contains($clasificacion, '18') => 'bg-[#D9383A] text-white',
                        str_contains($clasificacion, '14') => 'bg-[#E5B822] text-[#102A36]',
                        default => 'bg-[#38B261] text-white',
                    };
                @endphp

                {{-- Tarjeta de cada película --}}
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-lg">


                    {{-- ================================= --}}
                    {{-- 6. IMAGEN VERTICAL + ETIQUETA     --}}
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
                            {{-- Título de la película --}}
                            <h3 class="text-lg font-bold text-[#102A36]">
                                {{ $pelicula->titulo }}
                            </h3>

                            {{-- Género, duración y clasificación --}}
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

                {{-- Mensaje si no existen películas registradas --}}
                <p class="col-span-full text-center text-gray-500">
                    No hay películas registradas.
                </p>

            @endforelse

        </div>


        {{-- ======================================== --}}
        {{-- 9. BOTÓN PARA VER TODA LA CARTELERA       --}}
        {{-- ======================================== --}}

        <a
            href="{{ route('cartelera') }}"
            class="mt-6 block rounded-xl bg-azul-grisaceo px-4 py-3 text-center font-bold text-white transition hover:opacity-90"
        >
            Ver cartelera completa
        </a>

    </main>

</x-layout-cinetec>