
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

            <input
                name="buscar"
                value="{{ request('buscar') }}"
                placeholder="Buscar película..."
                class="min-w-48 flex-1 rounded-lg border p-3"
            >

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

@endsection
