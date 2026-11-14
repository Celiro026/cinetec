
{{-- 
    CINETEC - ADMINISTRACIÓN DE PELÍCULAS

    Laboratorio 10: Vistas Blade y Tailwind CSS.
    Laboratorio 12: Datos obtenidos mediante Eloquent.
    Laboratorio 13: Listado, búsqueda y acciones CRUD.
--}}

{{-- Utilizar el layout administrativo --}}
@extends('layouts.admin.app')

{{-- Título de la página --}}
@section('title', 'Administrar películas')

{{-- Inicio del contenido --}}
@section('content')

<h2 class="text-3xl font-bold text-[#102A36] mb-6">
    Administración de películas
</h2>

<div class="bg-white rounded-xl shadow p-6">

    {{-- Encabezado y botón de registro --}}
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

        <h3 class="text-xl font-semibold text-[#214653]">
            Películas registradas
        </h3>

        <a href="{{ route('admin.peliculas.create') }}"
           class="bg-[#F28C45] text-white px-5 py-2 rounded-lg hover:bg-[#E67832] transition">
            + Registrar película
        </a>

    </div>

    {{-- Mostrar mensajes de confirmación --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-700 rounded-lg p-4 mb-5">
            {{ session('success') }}
        </div>
    @endif

    {{-- Cantidad de películas --}}
    <p class="text-gray-600 mb-4">
        {{ $peliculas->total() }} películas encontradas.
    </p>

    {{-- Formulario de búsqueda mediante GET --}}
    <form action="{{ route('admin.peliculas.index') }}"
          method="GET"
          class="flex flex-wrap gap-2 mb-5">

        <input
            type="search"
            name="buscar"
            placeholder="Buscar película por título..."
            value="{{ request('buscar') }}"
            class="border border-gray-300 rounded-lg px-4 py-2 flex-1 min-w-48"
        >

        <button type="submit"
                class="bg-[#214653] text-white px-5 py-2 rounded-lg hover:bg-[#102A36] transition">
            Buscar
        </button>

    </form>

    {{-- Tabla de películas --}}
    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead>
                <tr class="bg-[#102A36] text-white">
                    <th class="p-3">Título</th>
                    <th class="p-3">Género</th>
                    <th class="p-3">Duración</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>

                {{-- Recorrer las películas del controlador --}}
                @forelse ($peliculas as $pelicula)

                    <tr class="border-b hover:bg-gray-50 transition">

                        {{-- Título --}}
                        <td class="p-3">
                            {{ $pelicula->titulo }}
                        </td>

                        {{-- Género --}}
                        <td class="p-3">
                            {{ $pelicula->genero }}
                        </td>

                        {{-- Duración --}}
                        <td class="p-3">
                            {{ $pelicula->duracion }} min
                        </td>

                        {{-- Estado --}}
                        <td class="p-3">

                            @if ($pelicula->estado == 'activa')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Activa
                                </span>

                            @else

                                <span class="bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                                    Inactiva
                                </span>

                            @endif

                        </td>

                        {{-- Acciones del CRUD --}}
                        <td class="p-3">

                            <div class="flex flex-wrap items-center justify-center gap-3">

                                {{-- Ver película --}}
                                <a href="{{ route('admin.peliculas.show', $pelicula) }}"
                                   class="bg-[#F28C45] hover:bg-[#E67832] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                    Ver
                                </a>

                                {{-- Editar película --}}
                                <a href="{{ route('admin.peliculas.edit', $pelicula) }}"
                                   class="bg-[#214653] hover:bg-[#102A36] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                    Editar
                                </a>

                                {{-- Desactivación lógica --}}
                                @if ($pelicula->estado == 'activa')

                                    <form action="{{ route('admin.peliculas.destroy', $pelicula) }}"
                                          method="POST">

                                        {{-- Protección CSRF --}}
                                        @csrf

                                        {{-- Simular método DELETE --}}
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-[#F28C45] hover:bg-[#E67832] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                            Desactivar
                                        </button>

                                    </form>

                                @else

                                    <span class="text-gray-500 text-sm whitespace-nowrap">
                                        Sin acciones
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    {{-- Mensaje cuando no hay películas --}}
                    <tr>
                        <td colspan="5" class="p-5 text-center text-gray-500">
                            No hay películas registradas.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Enlaces de paginación --}}
    <div class="mt-6">
        {{ $peliculas->links() }}
    </div>

</div>

{{-- Fin del contenido --}}
@endsection
