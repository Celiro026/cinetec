
@extends('layouts.admin.app')

@section('title', 'Administrar películas')

@section('content')

<h2 class="text-3xl font-bold text-[#102A36] mb-6">
    Administración de películas
</h2>

<div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-semibold text-[#214653]">
            Películas registradas
        </h3>

        <a href="{{ route('admin.peliculas.create') }}"
           class="bg-[#F28C45] text-white px-5 py-2 rounded-lg hover:bg-[#E67832] transition">
            + Registrar película
        </a>
    </div>

    <p class="text-gray-600 mb-4">
        {{ $peliculas->total() }} películas encontradas.
    </p>

    <form action="{{ route('admin.peliculas.index') }}"
          method="GET"
          class="flex gap-2 mb-5">

        <input
            type="search"
            name="buscar"
            placeholder="Buscar película por título..."
            value="{{ request('buscar') }}"
            class="border border-gray-300 rounded-lg px-4 py-2 flex-1"
        >

        <button type="submit"
                class="bg-[#214653] text-white px-5 py-2 rounded-lg hover:bg-[#102A36] transition">
            Buscar
        </button>

    </form>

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
                @forelse ($peliculas as $pelicula)

                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="p-3">{{ $pelicula->titulo }}</td>

                        <td class="p-3">{{ $pelicula->genero }}</td>

                        <td class="p-3">{{ $pelicula->duracion }} min</td>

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

                        <td class="p-3">
                            <div class="flex items-center justify-center gap-3">

                               <a href="{{ route('admin.peliculas.show', $pelicula) }}"
   class="bg-[#F28C45] hover:bg-[#E67832] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
    Ver
</a>

                                <a href="{{ route('admin.peliculas.edit', $pelicula) }}"
                                   class="bg-[#214653] hover:bg-[#102A36] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                    Editar
                                </a>

                                @if ($pelicula->estado == 'activa')

                                    <form action="{{ route('admin.peliculas.destroy', $pelicula) }}"
                                          method="POST">
                                        @csrf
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

                    <tr>
                        <td colspan="5" class="p-5 text-center">
                            No hay películas registradas.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-6">
        {{ $peliculas->links() }}
    </div>

</div>

@endsection
