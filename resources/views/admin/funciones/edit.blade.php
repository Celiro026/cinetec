{{--
    CINETEC - EDITAR FUNCIÓN

    GLAB 10: Vistas Blade y Tailwind CSS.
    GLAB 13: Formulario edit y método update.
--}}

@extends('layouts.admin.app')

@section('title', 'Editar función')

@section('content')

{{-- TÍTULO --}}
<h2 class="mb-6 text-3xl font-bold text-[#102A36]">
    Editar función
</h2>

{{-- CONTENEDOR PRINCIPAL --}}
<div class="max-w-3xl rounded-xl bg-white p-6 shadow">

    {{-- MENSAJE DE ERROR --}}
    @if (session('error'))
    <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
        {{ session('error') }}
    </div>
    @endif

    {{-- ERRORES DE VALIDACIÓN --}}
    @if ($errors->any())
    <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">

        <ul class="list-disc pl-5">

            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>
    @endif

    {{-- FORMULARIO DE EDICIÓN --}}
    <form method="POST"
        action="{{ route('admin.funciones.update', $funcion) }}"
        class="space-y-5">

        @csrf
        @method('PUT')


        {{-- PELÍCULA (NO SE PUEDE CAMBIAR AL EDITAR) --}}
        <div>

            <label for="buscar_pelicula"
                class="mb-2 block font-semibold">
                Película
            </label>

            <div class="relative">

                {{-- Icono de lupa --}}
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                    class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>

                {{-- Campo de solo lectura con el nombre de la película --}}
                <input
                    type="text"
                    id="buscar_pelicula"
                    value="{{ $funcion->pelicula?->titulo }}"
                    readonly
                    class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 py-3 pl-12 pr-12 text-gray-600 focus:outline-none"
                >

                {{-- Candado: indica que el campo está bloqueado --}}
                <span
                    class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"
                    title="La película no se puede cambiar">
                    🔒
                </span>

            </div>

            {{-- ID de la película (no cambia) --}}
            <input
                type="hidden"
                name="pelicula_id"
                value="{{ $funcion->pelicula_id }}"
            >

            <p class="mt-2 text-sm text-gray-500">
                La película no se puede cambiar. Si necesitas otra, registra una nueva función.
            </p>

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

                @foreach ($salas as $sala)

                <option value="{{ $sala->id }}"
                    @selected(old('sala_id', $funcion->sala_id) == $sala->id)>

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
                    value="{{ old('fecha', $funcion->fecha) }}"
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
                    value="{{ old('hora_inicio', substr($funcion->hora_inicio, 0, 5)) }}"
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
                value="{{ old('precio_entrada', $funcion->precio_entrada) }}"
                required
                class="w-full rounded-lg border p-3">

        </div>

        {{-- INFORMACIÓN SOBRE LAS RESTRICCIONES --}}
        <p class="text-sm text-gray-500">
            No se permite editar funciones canceladas o con entradas vendidas.
            La hora de fin se calcula automáticamente.
        </p>

        {{-- BOTONES --}}
        <div class="flex flex-wrap gap-3 pt-4">

            <button type="submit"
                class="rounded-lg bg-[#F28C45] px-6 py-3 font-semibold text-white hover:bg-[#E67832]">
                Guardar cambios
            </button>

            <a href="{{ route('admin.funciones.index') }}"
                class="rounded-lg bg-[#214653] px-6 py-3 text-white hover:bg-[#102A36]">
                Volver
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