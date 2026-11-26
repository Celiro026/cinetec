@extends('layouts.admin.app')

@section('title', 'Administrar salas')

@section('content')

{{-- ENCABEZADO --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">

    <h2 class="text-3xl font-bold text-[#102A36]">
        Administración de salas
    </h2>

    <a href="{{ route('admin.salas.create') }}"
        class="rounded-lg bg-[#F28C45] px-5 py-3 font-semibold text-white hover:bg-[#E67832]">
        + Nueva sala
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
    <form action="{{ route('admin.salas.index') }}"
        method="GET"
        class="mb-5 flex flex-wrap gap-3">

        <input
            name="buscar"
            value="{{ request('buscar') }}"
            placeholder="Buscar por nombre o tipo..."
            class="min-w-48 flex-1 rounded-lg border p-3">

        <select name="estado"
            onchange="this.form.submit()"
            class="rounded-lg border p-3">

            <option value="">
                Todos los estados
            </option>

            <option value="activa"
                @selected(request('estado')==='activa' )>
                Activas
            </option>

            <option value="inactiva"
                @selected(request('estado')==='inactiva' )>
                Inactivas
            </option>

        </select>

        <button type="submit"
            class="rounded-lg bg-[#214653] px-5 py-3 text-white transition hover:bg-[#102A36]">
            Buscar
        </button>

        <a href="{{ route('admin.salas.index') }}"
            class="rounded-lg bg-gray-200 px-5 py-3 transition hover:bg-gray-300">
            Limpiar
        </a>

    </form>

    {{-- TOTAL DE SALAS --}}
    <p class="mb-4 text-sm text-gray-600">
        {{ $salas->total() }} {{ $salas->total() === 1 ? 'sala encontrada' : 'salas encontradas' }}
    </p>

    {{-- TABLA DE SALAS --}}
    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            {{-- CABECERA DE LA TABLA --}}
            <thead class="bg-[#102A36] text-white">

                <tr>
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Tipo</th>
                    <th class="p-3">Capacidad</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3">Acciones</th>
                </tr>

            </thead>

            {{-- CUERPO DE LA TABLA --}}
            <tbody>

                @forelse ($salas as $sala)

                <tr class="border-b hover:bg-gray-50">

                    {{-- NOMBRE --}}
                    <td class="p-3 font-semibold">
                        {{ $sala->nombre_sala }}
                    </td>

                    {{-- TIPO --}}
                    <td class="p-3">
                        {{ $sala->tipo_sala }}
                    </td>

                    {{-- CAPACIDAD --}}
                    <td class="p-3">
                        {{ $sala->capacidad }} asientos
                    </td>

                    {{-- ESTADO --}}
                    <td class="p-3">

                        <span class="rounded-full px-3 py-1 {{ $sala->estado === 'activa' ? 'bg-[#0F9BA8] text-white' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($sala->estado) }}
                        </span>

                    </td>

                    {{-- ACCIONES --}}
                    <td class="p-3">

                        <div class="flex flex-wrap gap-2">

                            {{-- VER DETALLE --}}
                            <a href="{{ route('admin.salas.show', $sala) }}"
                                class="rounded bg-[#F28C45] px-3 py-2 text-white transition hover:bg-[#E67832]">
                                Ver
                            </a>

                            {{-- EDITAR --}}
                            <a href="{{ route('admin.salas.edit', $sala) }}"
                                class="rounded bg-[#214653] px-3 py-2 text-white transition hover:bg-[#102A36]">
                                Editar
                            </a>

                            {{-- DESACTIVAR / ACTIVAR --}}
                            <form action="{{ route('admin.salas.destroy', $sala) }}"
                                method="POST"
                                data-confirm="{{ $sala->estado === 'activa' ? '¿Desactivar esta sala?' : '¿Activar esta sala?' }}"
                                onsubmit="return confirm(this.dataset.confirm)">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="rounded px-3 py-2 text-white transition {{ $sala->estado === 'activa' ? 'bg-red-600 hover:bg-red-700' : 'bg-[#0F9BA8] hover:bg-[#0c828d]' }}">
                                    {{ $sala->estado === 'activa' ? 'Desactivar' : 'Activar' }}
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                {{-- CUANDO NO HAY REGISTROS --}}
                <tr>
                    <td colspan="5"
                        class="p-6 text-center text-gray-500">
                        No hay salas registradas.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINACIÓN --}}
    <div class="mt-6">
        {{ $salas->links() }}
    </div>

</div>

@endsection