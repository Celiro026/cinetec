
{{-- Utilizamos el componente principal de CineTec --}}
<x-layout-cinetec>

    {{-- Encabezado provisional de la cartelera --}}
    <header class="bg-marca px-6 py-8 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">
                Cartelera
            </h1>

            <p class="mt-2">
                Descubre nuestras películas disponibles.
            </p>
        </div>
    </header>

    {{-- Contenido de la cartelera --}}
    <main class="mx-auto max-w-6xl px-6 py-10">
        <!-- Buscador de películas -->
        <input
            type="text"
            id="buscar"
            placeholder="Buscar película..."
            class="mb-6 w-full rounded-lg border p-3"
        >

        {{-- Recorremos las películas enviadas por CompraController --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

            @foreach ($peliculas as $pelicula)

                <article class="pelicula rounded-lg bg-white p-5 shadow-md">

                    <h2 class="text-xl font-bold">
                        {{ $pelicula['titulo'] }}
                    </h2>

                    <p class="mt-2 text-gray-600">
                        {{ $pelicula['genero'] }}
                    </p>

                    <p class="mt-1 text-gray-600">
                        Duración: {{ $pelicula['duracion'] }}
                    </p>

                    <p class="mt-1 text-gray-600">
                        Clasificación: {{ $pelicula['clasificacion'] }}
                    </p>
                    {{-- Enlace para seleccionar la función de una película --}}

                    <a href="{{ route('funciones', ['pelicula' => $pelicula['id']]) }}"
                    class="mt-4 block rounded-lg bg-marca px-4 py-3 text-center font-semibold text-white hover:bg-petroleo">
                        Ver horarios
                    </a>


                </article>

            @endforeach

        </div>
    </main>

</x-layout-cinetec>
