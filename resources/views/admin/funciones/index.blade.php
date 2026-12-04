
{{-- GLAB 10: Blade/Tailwind. GLAB 12: relaciones. GLAB 13: index CRUD. --}}

@extends('layouts.admin.app')

@section('title', 'Administración de funciones')

@section('content')

    {{-- ENCABEZADO --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">

        <h2 class="text-3xl font-bold text-[#102A36]">
            Administración de funciones
        </h2>

        <a href="{{ route('admin.funciones.create') }}"
           class="rounded-lg bg-[#F28C45] px-5 py-3 font-semibold text-white hover:bg-[#E67832]">
            + Nueva función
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

    {{-- ERRORES DE VALIDACIÓN --}}
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="rounded-xl bg-white p-6 shadow">

        {{-- FORMULARIO DE BÚSQUEDA Y FILTROS --}}
        <form action="{{ route('admin.funciones.index') }}"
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

                    @foreach ($peliculas as $pelicula)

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
                    class="rounded-lg border p-3">

                <option value="">
                    Todos los estados
                </option>

                <option value="activa"
                        @selected(request('estado') === 'activa')>
                    Activas
                </option>

                <option value="cancelada"
                        @selected(request('estado') === 'cancelada')>
                    Canceladas
                </option>

            </select>

            <button type="submit"
                    class="rounded-lg bg-[#214653] px-5 py-3 text-white transition hover:bg-[#102A36]">
                Filtrar
            </button>

            <a href="{{ route('admin.funciones.index') }}"
               class="rounded-lg bg-gray-200 px-5 py-3 transition hover:bg-gray-300">
                Limpiar
            </a>

        </form>

        {{-- TOTAL DE FUNCIONES --}}
        <p class="mb-4 text-sm text-gray-600">
            {{ $funciones->total() }} funciones encontradas
        </p>

        {{-- TABLA DE FUNCIONES --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                {{-- CABECERA DE LA TABLA --}}
                <thead class="bg-[#102A36] text-white">

                    <tr>
                        <th class="p-3">Película</th>
                        <th class="p-3">Sala</th>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Horario</th>
                        <th class="p-3">Precio</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>

                </thead>

                {{-- CUERPO DE LA TABLA --}}
                <tbody>

                    @forelse ($funciones as $funcion)

                        <tr class="border-b hover:bg-gray-50">

                            {{-- PELÍCULA --}}
                            <td class="p-3 font-semibold">
                                {{ $funcion->pelicula?->titulo ?? 'Película no disponible' }}
                            </td>

                            {{-- SALA --}}
                            <td class="p-3">
                                {{ $funcion->sala?->nombre_sala ?? 'Sala no disponible' }}
                            </td>

                            {{-- FECHA --}}
                            <td class="p-3">
                                {{ \Carbon\Carbon::parse($funcion->fecha)->format('d/m/Y') }}
                            </td>

                            {{-- HORARIO --}}
                            <td class="p-3">
                                {{ substr($funcion->hora_inicio, 0, 5) }}
                                –
                                {{ $funcion->hora_fin ? substr($funcion->hora_fin, 0, 5) : 'Por calcular' }}
                            </td>

                            {{-- PRECIO --}}
                            <td class="p-3">
                                S/ {{ number_format($funcion->precio_entrada, 2) }}
                            </td>

                            {{-- ESTADO --}}
                            <td class="p-3">

                                <span class="rounded-full px-3 py-1 {{ $funcion->estado === 'activa' ? 'bg-[#0F9BA8] text-white' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($funcion->estado) }}
                                </span>

                            </td>

                            {{-- ACCIONES --}}
                            <td class="p-3">

                                <div class="flex flex-wrap gap-2">

                                    {{-- VER DETALLE --}}
                                    <a href="{{ route('admin.funciones.show', $funcion) }}"
                                       class="rounded bg-[#F28C45] px-3 py-2 text-white transition hover:bg-[#E67832]">
                                        Ver
                                    </a>

                                    {{-- ACCIONES SEGÚN EL ESTADO --}}
                                    @if ($funcion->estado === 'activa')

                                        {{-- EDITAR FUNCIÓN ACTIVA --}}
                                        <a href="{{ route('admin.funciones.edit', $funcion) }}"
                                           class="rounded bg-[#214653] px-3 py-2 text-white transition hover:bg-[#102A36]">
                                            Editar
                                        </a>

                                        {{-- CANCELAR FUNCIÓN ACTIVA --}}
                                        <form
                                            action="{{ route('admin.funciones.destroy', $funcion) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Deseas cancelar esta función?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded bg-red-600 px-3 py-2 text-white transition hover:bg-red-700"
                                            >
                                                Cancelar
                                            </button>

                                        </form>

                                    @elseif ($funcion->estado === 'cancelada')

                                        {{-- REABRIR FUNCIÓN CANCELADA --}}
                                        <form
                                            action="{{ route('admin.funciones.reactivar', $funcion) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Deseas reabrir esta función?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="bg-[#0F9BA8] hover:bg-[#0b7f8a] text-white px-3 py-2 rounded-lg text-sm transition"
                                            >
                                                Reabrir
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- CUANDO NO HAY REGISTROS --}}
                        <tr>
                            <td colspan="7"
                                class="p-6 text-center text-gray-500">
                                No hay funciones registradas.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINACIÓN --}}
        <div class="mt-6">
            {{ $funciones->links() }}
        </div>

    </div>
        {{-- SCRIPT DEL BUSCADOR DE PELÍCULAS --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const contenedor = document.getElementById('contenedor-buscador-peliculas');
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
            limpiar.classList.toggle('hidden', buscador.value.trim() === '');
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
                const coincide = normalizar(opcion.dataset.nombre).includes(texto);
                opcion.classList.toggle('hidden', !coincide);
                if (coincide) coincidencias++;
            });

            sinResultados.classList.toggle('hidden', coincidencias !== 0);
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
