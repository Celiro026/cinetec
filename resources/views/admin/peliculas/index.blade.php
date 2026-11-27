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

            <input
                name="buscar"
                value="{{ request('buscar') }}"
                placeholder="Buscar película..."
                class="min-w-48 flex-1 rounded-lg border p-3"
            >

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

@endsection