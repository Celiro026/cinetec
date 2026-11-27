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

        {{-- ======================================== --}}
        {{-- 10. BANNER PROMOCIONAL DE CONFITERÍA      --}}
        {{-- ======================================== --}}

        <section class="relative mt-14 overflow-hidden rounded-3xl bg-gradient-to-r from-[#0B222D] via-[#102A36] to-[#1D3E4C] px-6 py-10 text-white shadow-2xl sm:px-12 sm:py-12">

            {{-- Efectos de luz cálida y cinta cinematográfica de fondo --}}
            <div class="pointer-events-none absolute -left-16 -top-16 h-64 w-64 rounded-full bg-[#1C5D73]/30 blur-3xl"></div>
            <div class="pointer-events-none absolute right-10 top-1/2 h-72 w-72 -translate-y-1/2 rounded-full bg-[#F28C45]/25 blur-3xl"></div>

            {{-- Cinta de película decorativa arriba a la izquierda --}}
            <div class="pointer-events-none absolute -left-6 top-3 -rotate-12 opacity-20">
                <div class="flex gap-1.5 border-y-4 border-[#38BDF8] py-1.5">
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                </div>
            </div>

            {{-- Cinta de película decorativa abajo a la derecha --}}
            <div class="pointer-events-none absolute -right-6 bottom-3 -rotate-12 opacity-20">
                <div class="flex gap-1.5 border-y-4 border-[#38BDF8] py-1.5">
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                    <span class="h-4 w-6 rounded-sm bg-[#38BDF8]"></span>
                </div>
            </div>

            <div class="relative z-10 grid items-center gap-10 lg:grid-cols-12">

                {{-- COLUMNA IZQUIERDA: LOGO2, TÍTULO Y BOTÓN --}}
                <div class="flex flex-col items-center text-center lg:col-span-6 lg:items-start lg:text-left">

                    {{-- Logo oficial logo2.png --}}
                    <div class="mb-4">
                        <img
                            src="{{ asset('img/logo2.png') }}"
                            alt="Logo CineTec"
                            class="h-10 w-auto object-contain"
                        >
                    </div>

                    {{-- Píldora naranja "Visita nuestra" --}}
                    <span class="inline-block rounded-full bg-gradient-to-r from-[#F28C45] to-[#F7A35C] px-5 py-1.5 text-sm font-extrabold text-white shadow-md">
                        Visita nuestra
                    </span>

                    {{-- Título principal "Confitería" + Icono de canchita --}}
                    <div class="mt-2 flex items-center gap-3">
                        <h2 class="text-4xl font-black tracking-tight text-white drop-shadow sm:text-5xl">
                            Confitería
                        </h2>

                        {{-- Icono SVG estilo neón naranja --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-[#F28C45] drop-shadow" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 26h28l-4 28H22L18 26z" />
                            <path d="M27 26l2 28M37 26l-2 28" />
                            <path d="M18 26c-2-4 2-9 7-8 2-5 9-6 13-1 4-4 11-1 10 5 4 1 5 6 0 8" />
                            <path d="M24 8l-2-4M32 6V2M40 8l2-4" />
                        </svg>
                    </div>

                    {{-- Subtítulo --}}
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-gray-200 sm:text-base">
                        Disfruta de tus snacks favoritos y vive la mejor experiencia de cine.
                    </p>

                    {{-- Botón píldora naranja "Ir a Confitería >" --}}
                    <a
                        href="{{ route('confiteria') }}"
                        class="mt-6 inline-flex items-center gap-3 rounded-full bg-gradient-to-r from-[#F28C45] to-[#E67832] px-7 py-3.5 text-base font-extrabold text-white shadow-lg shadow-[#F28C45]/30 transition duration-300 hover:-translate-y-0.5 hover:brightness-110"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span>Ir a Confitería</span>
                        <span class="text-lg leading-none">&rsaquo;</span>
                    </a>

                </div>

                {{-- COLUMNA DERECHA: COMPOSICIÓN DE COMBO CINETEC --}}
                <div class="relative flex items-end justify-center lg:col-span-6">

                    <div class="relative flex items-end justify-center gap-2 pt-6 sm:gap-4">

                        {{-- 1. Bandeja de Nachos --}}
                        <div class="z-10 flex flex-col items-center">
                            <div class="flex -space-x-2 text-3xl sm:text-4xl">
                                <span class="-rotate-12">🧀</span>
                                <span class="rotate-12">🌮</span>
                            </div>
                            <div class="mt-1 flex h-11 w-24 items-center justify-center rounded-b-xl border-t-4 border-[#F28C45] bg-[#B91C1C] px-2 text-[10px] font-extrabold tracking-wider text-white shadow-lg sm:w-28">
                                NACHOS
                            </div>
                        </div>

                        {{-- 2. Balde Central de Canchita con logo2.png --}}
                        <div class="z-20 flex flex-col items-center">
                            <div class="-mb-3 flex items-center justify-center text-4xl sm:text-5xl">
                                <span>🍿🍿</span>
                            </div>

                            {{-- Cuerpo rayado rojo y crema del balde --}}
                            <div class="relative flex h-40 w-32 flex-col items-center justify-center overflow-hidden rounded-b-2xl border-t-4 border-white shadow-2xl sm:h-44 sm:w-36"
                                 style="background: repeating-linear-gradient(90deg, #DC2626 0px, #DC2626 14px, #F6F4EF 14px, #F6F4EF 28px);">

                                {{-- Sello circular central con logo2.png --}}
                                <div class="flex h-20 w-20 items-center justify-center rounded-full border-2 border-gray-200 bg-[#F6F4EF] p-2 shadow-md sm:h-24 sm:w-24">
                                    <img
                                        src="{{ asset('img/logo2.png') }}"
                                        alt="CineTec"
                                        class="h-full w-full object-contain"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- 3. Vaso de Bebida con logo2.png --}}
                        <div class="z-10 flex flex-col items-center">
                            <div class="h-5 w-1.5 translate-x-2 rotate-12 rounded-t bg-[#F28C45]"></div>
                            <div class="h-2.5 w-20 rounded-full bg-gray-100 shadow sm:w-24"></div>

                            {{-- Cuerpo rojo del vaso --}}
                            <div class="flex h-28 w-16 flex-col items-center justify-center rounded-b-xl bg-gradient-to-b from-[#DC2626] to-[#991B1B] p-2 shadow-xl sm:h-32 sm:w-20">
                                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-white/95 p-1.5 shadow-sm">
                                    <img
                                        src="{{ asset('img/logo2.png') }}"
                                        alt="CineTec"
                                        class="h-full w-full object-contain"
                                    >
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- ======================================== --}}
        {{-- 11. SECCIÓN NOSOTROS (CINETEC)            --}}
        {{-- ======================================== --}}

        <section class="mt-14 overflow-hidden rounded-3xl border border-[#102A36]/10 bg-white p-8 shadow-xl sm:p-10">

            <div class="grid items-center gap-8 lg:grid-cols-12">

                {{-- COLUMNA IZQUIERDA: HISTORIA Y BOTÓN --}}
                <div class="lg:col-span-7">

                    <div class="inline-flex items-center gap-2 rounded-full bg-[#F28C45]/15 px-4 py-1.5 text-xs font-extrabold tracking-wider text-[#B85F25] uppercase">
                        <span>🎬 Conoce CineTec</span>
                    </div>

                    <h2 class="mt-4 text-2xl font-black text-[#102A36] sm:text-3xl">
                        Más que un cine, tu mejor experiencia
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-[#214653] sm:text-base">
                        En <strong>CineTec</strong> combinamos salas modernas, sonido envolvente y la mejor atención para que disfrutes cada estreno junto a quienes más quieres. Descubre quiénes somos, nuestra misión y todo lo que preparamos para ti.
                    </p>

                    {{-- Botón hacia la página Nosotros --}}
                    <div class="mt-6">
                        <a
                            href="{{ route('nosotros') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#102A36] px-6 py-3.5 text-sm font-bold text-white shadow-md transition duration-300 hover:-translate-y-0.5 hover:bg-[#214653]"
                        >
                            <span>Conocer más sobre nosotros</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#F28C45]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>

                </div>

                {{-- COLUMNA DERECHA: PILARES DE LA EXPERIENCIA --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:col-span-5">

                    <div class="rounded-2xl border border-[#102A36]/10 bg-[#F6F4EF] p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F28C45]/20 text-xl">
                            🎟️
                        </div>
                        <h3 class="mt-3 text-sm font-extrabold text-[#102A36]">
                            Salas Modernas
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#214653]">
                            Butacas cómodas y proyección digital de alta definición.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#102A36]/10 bg-[#F6F4EF] p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#102A36]/10 text-xl">
                            🔊
                        </div>
                        <h3 class="mt-3 text-sm font-extrabold text-[#102A36]">
                            Sonido Envolvente
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-[#214653]">
                            Audio inmersivo para vivir cada escena al máximo.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#102A36]/10 bg-[#F6F4EF] p-5 sm:col-span-2">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F28C45]/20 text-xl">
                                ⭐
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-[#102A36]">
                                    Atención y Calidad Garantizada
                                </h3>
                                <p class="mt-0.5 text-xs text-[#214653]">
                                    Compra fácil en línea y atención pensada para tu comodidad.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section>
        
    </main>

    

</x-layout-cinetec>