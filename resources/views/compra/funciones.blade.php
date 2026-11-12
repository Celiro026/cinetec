
{{-- Utilizamos el layout principal de CineTec --}}
<x-layout-cinetec>

    {{-- Encabezado de selección de funciones --}}
    <header class="bg-marca px-6 py-8 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">
                Seleccionar función
            </h1>
            <p class="mt-2">
                Elige la fecha y el horario de tu película.
            </p>
        </div>
    </header>

    {{-- Contenido principal --}}
    <main class="mx-auto max-w-6xl px-6 py-10">

        <div class="rounded-lg bg-white p-6 shadow-md">

            <h2 class="mb-4 text-xl font-bold">
                Funciones disponibles
            </h2>


            {{-- Mostramos la película recibida desde el controlador --}}
            <p class="text-gray-600">
                Película seleccionada: {{ $pelicula }}
            </p>


        </div>

    </main>

</x-layout-cinetec>
