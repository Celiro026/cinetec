{{--
    CINETEC - ADMINISTRACIÓN DE SALAS
--}}

{{-- Utilizar el layout administrativo --}}
@extends('layouts.admin.app')

{{-- Título de la página --}}
@section('title', 'Administrar salas')

{{-- Inicio del contenido --}}
@section('content')

<h2 class="text-3xl font-bold text-[#102A36] mb-6">
    Administración de salas
</h2>

<div class="bg-white rounded-xl shadow p-6">

    {{-- Encabezado y botón de registro --}}
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

        <h3 class="text-xl font-semibold text-[#214653]">
            Salas registradas
        </h3>

        <a href="{{ route('admin.salas.create') }}"
            class="bg-[#F28C45] text-white px-5 py-2 rounded-lg hover:bg-[#E67832] transition">
            + Registrar sala
        </a>

    </div>

    {{-- Mostrar mensajes de confirmación --}}
    @if (session('success'))
    <div class="bg-[#0F9BA8] text-white rounded-lg p-4 mb-5">
        {{ session('success') }}
    </div>
    @endif

    {{-- Cantidad de salas --}}
    <p class="text-gray-600 mb-4">
        {{ $salas->total() }} salas encontradas.
    </p>

    {{-- Formulario de búsqueda mediante GET --}}
    <form action="{{ route('admin.salas.index') }}"
        method="GET"
        class="flex flex-wrap gap-2 mb-5">

        <input
            type="search"
            name="buscar"
            placeholder="Buscar sala por nombre o tipo..."
            value="{{ request('buscar') }}"
            class="border border-gray-300 rounded-lg px-4 py-2 flex-1 min-w-48">

        <button type="submit"
            class="bg-[#214653] text-white px-5 py-2 rounded-lg hover:bg-[#102A36] transition">
            Buscar
        </button>

    </form>

    {{-- Tabla de salas --}}
    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead>
                <tr class="bg-[#102A36] text-white">
                    <th class="p-3">Sala</th>
                    <th class="p-3">Tipo</th>
                    <th class="p-3">Distribución</th>
                    <th class="p-3">Capacidad</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>

                {{-- Recorrer las salas del controlador --}}
                @forelse ($salas as $sala)

                <tr class="border-b hover:bg-gray-50 transition">

                    {{-- Nombre --}}
                    <td class="p-3">
                        {{ $sala->nombre_sala }}
                    </td>

                    {{-- Tipo --}}
                    <td class="p-3">
                        {{ $sala->tipo_sala }}
                    </td>

                    {{-- Distribución --}}
                    <td class="p-3">
                        {{ $sala->filas }} filas × {{ $sala->columnas }} cols
                    </td>

                    {{-- Capacidad --}}
                    <td class="p-3">
                        {{ $sala->capacidad }} asientos
                    </td>

                    {{-- Estado --}}
                    <td class="p-3">

                        @if (($sala->estado ?? 'activa') == 'activa')

                        <span class="bg-[#0F9BA8] text-white px-3 py-1 rounded-full text-sm">
                            Activa
                        </span>

                        @else

                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                            Inactiva
                        </span>

                        @endif

                    </td>

                    {{-- Acciones del CRUD --}}
                    <td class="p-3">

                        <div class="flex flex-wrap items-center justify-center gap-3">

                            {{-- Ver sala --}}
                            <a href="{{ route('admin.salas.show', $sala) }}"
                                class="bg-[#F28C45] hover:bg-[#E67832] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                Ver
                            </a>

                            {{-- Editar sala --}}
                            <a href="{{ route('admin.salas.edit', $sala) }}"
                                class="bg-[#214653] hover:bg-[#102A36] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                Editar
                            </a>

                            {{-- Activar / Desactivar --}}
                            @if (($sala->estado ?? 'activa') == 'activa')

                            <form action="{{ route('admin.salas.destroy', $sala) }}"
                                method="POST"
                                onsubmit="return confirm('¿Desactivar esta sala?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                    Desactivar
                                </button>

                            </form>

                            @else

                            <form action="{{ route('admin.salas.activar', $sala) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="bg-[#0F9BA8] hover:bg-[#0c828d] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                    Activar
                                </button>

                            </form>

                            @endif

                        </div>

                    </td>

                </tr>

                @empty

                {{-- Mensaje cuando no hay salas --}}
                <tr>
                    <td colspan="6" class="p-5 text-center text-gray-500">
                        No hay salas registradas.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Enlaces de paginación --}}
    <div class="mt-6">
        {{ $salas->links() }}
    </div>

</div>

{{-- Fin del contenido --}}
@endsection