
{{--
    CINETEC - REGISTRAR FUNCIÓN

    GLAB 10: Vistas Blade y Tailwind CSS.
    GLAB 13: Formulario create y método store.
--}}

@extends('layouts.admin.app')

@section('title', 'Nueva función')

@section('content')

    {{-- TÍTULO --}}
    <h2 class="mb-6 text-3xl font-bold text-[#102A36]">
        Registrar función
    </h2>

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="max-w-3xl rounded-xl bg-white p-6 shadow">

        {{-- ERRORES DE VALIDACIÓN --}}
        @if ($errors->any())

            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">

                <ul class="list-disc pl-5">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- FORMULARIO PARA REGISTRAR UNA NUEVA FUNCIÓN --}}
        <form method="POST"
              action="{{ route('admin.funciones.store') }}"
              class="space-y-5">

            {{-- PROTECCIÓN CSRF --}}
            @csrf


        {{-- BUSCADOR DE PELÍCULAS CON AUTOCOMPLETADO --}}
        <div class="relative" id="contenedor-buscador-peliculas">

            <label for="buscar_pelicula"
                class="mb-2 block font-semibold">
                Película
            </label>

            {{-- Campo de búsqueda visual --}}
            <div class="relative">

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

                <input
                    type="text"
                    id="buscar_pelicula"
                    placeholder="Buscar película por nombre..."
                    autocomplete="off"
                    required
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

            </div>

            {{-- ID real que recibe Laravel --}}
            <input
                type="hidden"
                id="pelicula_id"
                name="pelicula_id"
                value="{{ old('pelicula_id') }}"
            >

            {{-- Lista de resultados --}}
            <div
                id="resultados_peliculas"
                class="absolute left-0 right-0 top-full z-50 mt-2 hidden max-h-64 overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl"
            >

                @foreach ($peliculas as $pelicula)

                    <button
                        type="button"
                        class="opcion-pelicula flex w-full items-center gap-3 border-b border-gray-100 px-4 py-3 text-left transition hover:bg-[#D9F3F6]"
                        data-id="{{ $pelicula->id }}"
                        data-nombre="{{ $pelicula->titulo }}"
                        data-duracion="{{ $pelicula->duracion }}">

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

            {{-- SELECCIONAR SALA --}}
            <div>

                <label for="sala_id"
                       class="mb-2 block font-semibold">
                    Sala
                </label>

                <select id="sala_id"
                        name="sala_id"
                        required
                        class="w-full rounded-lg border p-3">

                    <option value="">
                        Seleccione una sala
                    </option>

                    @foreach ($salas as $sala)

                        <option value="{{ $sala->id }}"
                                @selected(old('sala_id') == $sala->id)>

                            {{ $sala->nombre_sala }}
                            — {{ $sala->tipo_sala }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- FECHA Y HORA DE LA FUNCIÓN --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                {{-- FECHA --}}
                <div>

                    <label for="fecha"
                           class="mb-2 block font-semibold">
                        Fecha
                    </label>

                    <input id="fecha"
                           type="date"
                           name="fecha"
                           min="{{ now()->format('Y-m-d') }}"
                           value="{{ old('fecha') }}"
                           required
                           class="w-full rounded-lg border p-3">

                </div>

                {{-- HORA DE INICIO --}}
                <div>

                    <label for="hora_inicio"
                           class="mb-2 block font-semibold">
                        Hora de inicio
                    </label>

                    <input id="hora_inicio"
                           type="time"
                           name="hora_inicio"
                           value="{{ old('hora_inicio') }}"
                           required
                           class="w-full rounded-lg border p-3">

                </div>

            </div>

            {{-- PRECIO DE ENTRADA --}}
            <div>

                <label for="precio_entrada"
                       class="mb-2 block font-semibold">
                    Precio de entrada (S/)
                </label>

                <input id="precio_entrada"
                       type="number"
                       min="0.01"
                       max="999999.99"
                       step="0.01"
                       name="precio_entrada"
                       value="{{ old('precio_entrada') }}"
                       required
                       class="w-full rounded-lg border p-3">

            </div>

            {{-- INFORMACIÓN SOBRE LA PROGRAMACIÓN --}}
            <p class="text-sm text-gray-500">
                La hora de término se calcula según la duración de la película.
                No se permiten funciones superpuestas en la misma sala.
            </p>

            {{-- BOTONES DEL FORMULARIO --}}
            <div class="flex flex-wrap gap-3 pt-4">

                {{-- GUARDAR --}}
                <button type="submit"
                        class="rounded-lg bg-[#F28C45] px-6 py-3 font-semibold text-white hover:bg-[#E67832]">
                    Guardar función
                </button>

                {{-- CANCELAR --}}
                <a href="{{ route('admin.funciones.index') }}"
                   class="rounded-lg bg-[#214653] px-6 py-3 text-white hover:bg-[#102A36]">
                    Cancelar
                </a>

            </div>

        </form>

    </div>
        {{-- SCRIPT DEL BUSCADOR DE PELÍCULAS --}}
        <script>
        document.addEventListener('DOMContentLoaded', function () {

            const contenedor = document.getElementById(
                'contenedor-buscador-peliculas'
            );

            const buscador = document.getElementById('buscar_pelicula');
            const peliculaId = document.getElementById('pelicula_id');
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

            // Cargar la película actual al editar.
            const seleccionada = opciones.find(
                opcion => opcion.dataset.id === peliculaId.value
            );

            if (seleccionada) {
                buscador.value = seleccionada.dataset.nombre;
            }

            actualizarLimpiar();

            // Filtrar las películas mientras escribimos.
            buscador.addEventListener('input', function () {

                const texto = normalizar(buscador.value);

                // Se elimina el ID anterior al modificar el texto.
                peliculaId.value = '';
                buscador.setCustomValidity('');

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

            // Seleccionar película de los resultados.
            opciones.forEach(opcion => {

                opcion.addEventListener('click', function () {

                    buscador.value = opcion.dataset.nombre;
                    peliculaId.value = opcion.dataset.id;

                    buscador.setCustomValidity('');
                    resultados.classList.add('hidden');

                    actualizarLimpiar();
                });
            });

            // Limpiar el campo de búsqueda.
            limpiar.addEventListener('click', function () {

                buscador.value = '';
                peliculaId.value = '';

                buscador.setCustomValidity('');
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

            // Validar que se seleccionó una película real.
            buscador.form.addEventListener('submit', function (event) {

                if (!peliculaId.value) {

                    event.preventDefault();

                    buscador.setCustomValidity(
                        'Selecciona una película de los resultados.'
                    );

                    buscador.reportValidity();
                }
            });
        });
        </script>
@endsection
