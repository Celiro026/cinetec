{{-- 
    CINETEC - ADMINISTRACIÓN DE PELÍCULAS

    Laboratorio 10: Vistas Blade y Tailwind CSS.
    Laboratorio 12: Datos obtenidos mediante Eloquent.
    Laboratorio 13: Listado, búsqueda y acciones CRUD.
--}}

@extends('layouts.admin.app')

@section('title', 'Administrar películas')

@section('content')

    {{-- ENCABEZADO --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">

        <h2 class="text-3xl font-bold text-[#102A36]">
            Administración de películas
        </h2>

        <a href="{{ route('admin.peliculas.create') }}"
           class="rounded-lg bg-[#F28C45] px-5 py-3 font-semibold text-white hover:bg-[#E67832]">
            + Nueva película
        </a>

    </div>

    {{-- MENSAJES --}}
    @if (session('success'))
        <div class="mb-4 rounded-lg bg-[#0F9BA8] p-4 text-white">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="rounded-xl bg-white p-6 shadow">

        {{-- FORMULARIO DE BÚSQUEDA Y FILTROS --}}
        <form action="{{ route('admin.peliculas.index') }}"
              method="GET"
              class="mb-5 flex flex-wrap gap-3">

            {{-- BUSCADOR DE PELÍCULAS CON AUTOCOMPLETADO --}}
            <div class="relative min-w-48 flex-1" id="contenedor-buscador-peliculas">

                {{-- Icono de lupa --}}
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                    class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-500">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>

                {{-- Campo que se envía al filtrar (name="buscar") --}}
                <input
                    type="text"
                    id="buscar_pelicula"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar película por nombre..."
                    autocomplete="off"
                    class="w-full rounded-lg border border-gray-300 bg-white py-3 pl-12 pr-12 text-[#102A36] focus:border-[#0F9BA8] focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]/20"
                >

                {{-- Botón limpiar búsqueda --}}
                <button
                    type="button"
                    id="limpiar_pelicula"
                    class="absolute right-3 top-1/2 hidden -translate-y-1/2 rounded-full p-1 text-gray-500 hover:bg-gray-100"
                    aria-label="Limpiar película">
                    ✕
                </button>

                {{-- Lista de resultados --}}
                <div
                    id="resultados_peliculas"
                    class="absolute left-0 right-0 top-full z-50 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl"
                >

                    @foreach ($peliculasBuscador as $pelicula)

                        <button
                            type="button"
                            class="opcion-pelicula flex w-full items-center gap-3 border-b border-gray-100 px-4 py-3 text-left transition hover:bg-[#D9F3F6]"
                            data-nombre="{{ $pelicula->titulo }}">

                            {{-- Póster de la película --}}
                            @if ($pelicula->imagen_poster)
                                <img
                                    src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
                                    alt="{{ $pelicula->titulo }}"
                                    class="h-12 w-9 shrink-0 rounded object-cover">
                            @else
                                <div class="flex h-12 w-9 shrink-0 items-center justify-center rounded bg-gray-200 text-xs text-gray-500">
                                    🎬
                                </div>
                            @endif

                            {{-- Nombre y duración --}}
                            <div class="min-w-0">
                                <span class="block font-semibold text-[#102A36]">
                                    {{ $pelicula->titulo }}
                                </span>

                                <span class="text-sm text-gray-500">
                                    {{ $pelicula->duracion }} min
                                </span>
                            </div>

                        </button>

                    @endforeach

                    {{-- Mensaje cuando no hay coincidencias --}}
                    <p
                        id="sin_resultados_peliculas"
                        class="hidden px-4 py-4 text-sm text-gray-500">
                        No se encontraron películas.
                    </p>

                </div>

            </div>

                <select name="estado"
                    onchange="this.form.submit()"
                    class="rounded-lg border p-3">

                <option value="">
                    Todos los estados
                </option>

                <option value="activa"
                        @selected(request('estado') === 'activa')>
                    Activas
                </option>

                <option value="inactiva"
                        @selected(request('estado') === 'inactiva')>
                    Inactivas
                </option>

            </select>

            <button type="submit"
                    class="rounded-lg bg-[#214653] px-5 py-3 text-white transition hover:bg-[#102A36]">
                Buscar
            </button>

            <a href="{{ route('admin.peliculas.index') }}"
               class="rounded-lg bg-gray-200 px-5 py-3 transition hover:bg-gray-300">
                Limpiar
            </a>

        </form>

        {{-- TOTAL DE PELÍCULAS --}}
        <p class="mb-4 text-sm text-gray-600">
            {{ $peliculas->total() }} películas encontradas
        </p>

        {{-- TABLA DE PELÍCULAS --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                {{-- CABECERA DE LA TABLA --}}
                <thead class="bg-[#102A36] text-white">

                    <tr>
                        <th class="p-3">Título</th>
                        <th class="p-3">Género</th>
                        <th class="p-3">Duración</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>

                </thead>

                {{-- CUERPO DE LA TABLA --}}
                <tbody>

                    @forelse ($peliculas as $pelicula)

                        <tr class="border-b hover:bg-gray-50">

                            {{-- TÍTULO --}}
                            <td class="p-3 font-semibold">
                                {{ $pelicula->titulo }}
                            </td>

                            {{-- GÉNERO --}}
                            <td class="p-3">
                                {{ $pelicula->genero }}
                            </td>

                            {{-- DURACIÓN --}}
                            <td class="p-3">
                                {{ $pelicula->duracion }} min
                            </td>

                            {{-- ESTADO --}}
                            <td class="p-3">

                                <span class="rounded-full px-3 py-1 {{ $pelicula->estado === 'activa' ? 'bg-[#0F9BA8] text-white' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($pelicula->estado) }}
                                </span>

                            </td>

                            {{-- ACCIONES --}}
                            <td class="p-3">

                                <div class="flex flex-wrap gap-2">

                                    {{-- VER DETALLE --}}
                                    <a href="{{ route('admin.peliculas.show', $pelicula) }}"
                                       class="rounded bg-[#F28C45] px-3 py-2 text-white transition hover:bg-[#E67832]">
                                        Ver
                                    </a>

                                    {{-- EDITAR (también sirve para reactivar una película) --}}
                                    <a href="{{ route('admin.peliculas.edit', $pelicula) }}"
                                       class="rounded bg-[#214653] px-3 py-2 text-white transition hover:bg-[#102A36]">
                                        Editar
                                    </a>

                                    {{-- DESACTIVAR: solo si está activa --}}
                                    @if ($pelicula->estado === 'activa')

                                        <form action="{{ route('admin.peliculas.destroy', $pelicula) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Desactivar esta película?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded bg-red-600 px-3 py-2 text-white transition hover:bg-red-700">
                                                Desactivar
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- CUANDO NO HAY REGISTROS --}}
                        <tr>
                            <td colspan="5"
                                class="p-6 text-center text-gray-500">
                                No hay películas registradas.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINACIÓN --}}
        <div class="mt-6">
            {{ $peliculas->links() }}
        </div>

    </div>

    {{-- SCRIPT DEL BUSCADOR DE PELÍCULAS --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const contenedor = document.getElementById(
            'contenedor-buscador-peliculas'
        );

        const buscador = document.getElementById('buscar_pelicula');
        const resultados = document.getElementById('resultados_peliculas');
        const limpiar = document.getElementById('limpiar_pelicula');
        const sinResultados = document.getElementById('sin_resultados_peliculas');

        const opciones = Array.from(
            document.querySelectorAll('.opcion-pelicula')
        );

        // Normalizar texto para buscar sin importar tildes.
        function normalizar(texto) {
            return texto
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim();
        }

        // Mostrar u ocultar el botón de limpiar.
        function actualizarLimpiar() {
            limpiar.classList.toggle(
                'hidden',
                buscador.value.trim() === ''
            );
        }

        actualizarLimpiar();

        // Filtrar las películas mientras escribimos.
        buscador.addEventListener('input', function () {

            const texto = normalizar(buscador.value);

            actualizarLimpiar();

            if (!texto) {
                resultados.classList.add('hidden');
                return;
            }

            let coincidencias = 0;

            opciones.forEach(opcion => {

                const nombre = normalizar(opcion.dataset.nombre);
                const coincide = nombre.includes(texto);

                opcion.classList.toggle('hidden', !coincide);

                if (coincide) {
                    coincidencias++;
                }
            });

            sinResultados.classList.toggle(
                'hidden',
                coincidencias !== 0
            );

            resultados.classList.remove('hidden');
        });

        // Al elegir una película se filtra la tabla automáticamente.
        opciones.forEach(opcion => {

            opcion.addEventListener('click', function () {

                buscador.value = opcion.dataset.nombre;
                resultados.classList.add('hidden');

                actualizarLimpiar();
                buscador.form.submit();
            });
        });

        // Limpiar el campo de búsqueda.
        limpiar.addEventListener('click', function () {

            buscador.value = '';
            resultados.classList.add('hidden');

            actualizarLimpiar();
            buscador.focus();
        });

        // Cerrar la lista al hacer clic fuera.
        document.addEventListener('click', function (event) {

            if (!contenedor.contains(event.target)) {
                resultados.classList.add('hidden');
            }
        });
    });
    </script>

@endsection
