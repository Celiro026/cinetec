@php
    // Lee las imágenes de public/img/banners, en orden por nombre
    $carpeta = public_path('img/banners');

    $banners = \Illuminate\Support\Facades\File::isDirectory($carpeta)
        ? collect(\Illuminate\Support\Facades\File::files($carpeta))
            ->filter(fn ($archivo) => in_array(strtolower($archivo->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
            ->sortBy(fn ($archivo) => $archivo->getFilename(), SORT_NATURAL)
            ->values()
        : collect();
@endphp

{{-- Si la carpeta está vacía, no se muestra nada --}}
@if ($banners->isNotEmpty())
    <section id="carrusel"
             class="relative aspect-video w-full overflow-hidden rounded-xl bg-black/40 shadow-lg"
             aria-label="Destacados de CineTec">

        {{-- Imágenes completas (object-contain): no se recortan --}}
        @foreach ($banners as $i => $banner)
            <img src="{{ asset('img/banners/' . $banner->getFilename()) }}"
                 alt="Destacado {{ $i + 1 }} de CineTec"
                 class="carrusel-slide absolute inset-0 h-full w-full object-contain transition-opacity duration-700 {{ $i === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
        @endforeach

        {{-- Flechas --}}
        <button type="button" id="carrusel-prev" aria-label="Imagen anterior"
                class="absolute left-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-black/50 text-xl text-white transition hover:bg-black/70">
            &#8249;
        </button>
        <button type="button" id="carrusel-next" aria-label="Imagen siguiente"
                class="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-black/50 text-xl text-white transition hover:bg-black/70">
            &#8250;
        </button>

        {{-- Puntos --}}
        <div class="absolute inset-x-0 bottom-2 flex justify-center gap-1.5">
            @foreach ($banners as $i => $banner)
                <button type="button" data-indice="{{ $i }}" aria-label="Ir a la imagen {{ $i + 1 }}"
                        class="carrusel-punto h-2 w-2 rounded-full bg-white/50"></button>
            @endforeach
        </div>
    </section>

    <script>
        (function () {
            const contenedor = document.getElementById('carrusel');
            const slides = document.querySelectorAll('.carrusel-slide');
            const puntos = document.querySelectorAll('.carrusel-punto');
            let actual = 0;
            let temporizador = null;

            // Muestra la imagen número "indice" y marca su punto
            function mostrar(indice) {
                actual = (indice + slides.length) % slides.length;

                slides.forEach(function (img, i) {
                    const activa = i === actual;
                    img.classList.toggle('opacity-100', activa);
                    img.classList.toggle('opacity-0', !activa);
                    img.classList.toggle('pointer-events-none', !activa);
                });

                puntos.forEach(function (punto, i) {
                    const activo = i === actual;
                    punto.classList.toggle('bg-white', activo);
                    punto.classList.toggle('bg-white/50', !activo);
                });
            }

            // Cambia sola cada 5 segundos
            function iniciar() {
                detener();
                temporizador = setInterval(function () { mostrar(actual + 1); }, 3000);
            }

            function detener() {
                if (temporizador) { clearInterval(temporizador); }
            }

            document.getElementById('carrusel-prev').addEventListener('click', function () { mostrar(actual - 1); iniciar(); });
            document.getElementById('carrusel-next').addEventListener('click', function () { mostrar(actual + 1); iniciar(); });
            puntos.forEach(function (punto) {
                punto.addEventListener('click', function () { mostrar(Number(punto.dataset.indice)); iniciar(); });
            });

            // Se detiene al pasar el mouse por encima
            contenedor.addEventListener('mouseenter', detener);
            contenedor.addEventListener('mouseleave', iniciar);

            mostrar(0);
            iniciar();
        })();
    </script>
@endif