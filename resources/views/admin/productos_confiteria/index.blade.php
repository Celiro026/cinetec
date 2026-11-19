
@extends('layouts.admin.app')

@section('title', 'Administrar productos de confitería')

@section('content')

{{-- ENCABEZADO --}}
<div class="mb-6">
    <h2 class="text-3xl font-bold text-[#102A36]">
        Administración de confitería
    </h2>

    <p class="text-gray-500 mt-2">
        Gestiona los productos, precios y existencias de CineTec.
    </p>
</div>

{{-- CONTENEDOR PRINCIPAL --}}
<div class="bg-white rounded-xl shadow p-6">

    {{-- MENSAJES --}}
    @if (session('success'))
        <div class="mb-5 rounded-lg bg-green-100 border border-green-300 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-lg bg-red-100 border border-red-300 p-4 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- TÍTULO Y BOTÓN --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">

        <div>
            <h3 class="text-xl font-semibold text-[#214653]">
                Productos registrados
            </h3>

            <p class="text-gray-500 text-sm mt-1">
                {{ $productos->total() }} productos encontrados.
            </p>
        </div>

        <a href="{{ route('admin.productos-confiteria.create') }}"
           class="inline-flex justify-center items-center bg-[#F28C45] hover:bg-[#E67832] text-white font-semibold px-5 py-3 rounded-lg transition">
            + Registrar producto
        </a>

    </div>

    {{-- BUSCADOR Y FILTROS --}}
    <form action="{{ route('admin.productos-confiteria.index') }}"
          method="GET"
          class="bg-[#F6F4EF] rounded-xl p-4 mb-6">

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- BUSCAR --}}
            <div>
                <label class="block text-sm font-medium text-[#214653] mb-2">
                    Buscar producto
                </label>

                <input type="search"
                       name="buscar"
                       value="{{ $buscar }}"
                       placeholder="Nombre del producto..."
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            {{-- CATEGORÍA --}}
            <div>
                <label class="block text-sm font-medium text-[#214653] mb-2">
                    Categoría
                </label>

                <select name="categoria"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    <option value="">Todas las categorías</option>

                    @foreach ($categorias as $cat)
                        <option value="{{ $cat }}"
                            {{ $categoria == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- ESTADO --}}
            <div>
                <label class="block text-sm font-medium text-[#214653] mb-2">
                    Estado
                </label>

                <select name="estado"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    <option value="">Todos los estados</option>

                    <option value="activo"
                        {{ $estado == 'activo' ? 'selected' : '' }}>
                        Activos
                    </option>

                    <option value="inactivo"
                        {{ $estado == 'inactivo' ? 'selected' : '' }}>
                        Inactivos
                    </option>

                </select>
            </div>

            {{-- BOTONES --}}
            <div class="flex flex-wrap items-end gap-2">

                <button type="submit"
                        class="flex-1 bg-[#214653] hover:bg-[#102A36] text-white px-4 py-3 rounded-lg transition">
                    Buscar
                </button>

                <a href="{{ route('admin.productos-confiteria.index') }}"
                   class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-3 rounded-lg transition">
                    Limpiar
                </a>

            </div>

        </div>
    </form>

    {{-- TABLA DE PRODUCTOS --}}
    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead>
                <tr class="bg-[#102A36] text-white">

                    <th class="p-3">Producto</th>
                    <th class="p-3">Categoría</th>
                    <th class="p-3">Precio</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3 text-center">Acciones</th>

                </tr>
            </thead>

            <tbody>

                @forelse ($productos as $producto)

                    <tr class="border-b hover:bg-gray-50 transition">

                        {{-- NOMBRE E IMAGEN --}}
                        <td class="p-3">

                            <div class="flex items-center gap-3">

                                @if ($producto->imagen)
                                    <img src="{{ asset('storage/' . $producto->imagen) }}"
                                         alt="{{ $producto->nombre }}"
                                         class="w-12 h-12 object-cover rounded-lg">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                        <span class="text-xs">Sin foto</span>
                                    </div>
                                @endif

                                <span class="font-medium text-[#102A36]">
                                    {{ $producto->nombre }}
                                </span>

                            </div>

                        </td>

                        {{-- CATEGORÍA --}}
                        <td class="p-3 text-gray-700">
                            {{ $producto->categoria }}
                        </td>

                        {{-- PRECIO --}}
                        <td class="p-3 font-medium text-[#214653]">
                            S/ {{ number_format($producto->precio, 2) }}
                        </td>

                        {{-- STOCK --}}
                        <td class="p-3">

                            <div class="flex flex-col gap-2">

                                <span class="font-semibold text-[#102A36]">
                                    {{ $producto->stock }} unidades
                                </span>

                                @if ($producto->stock == 0)

                                    <span class="inline-block w-fit bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">
                                        Agotado
                                    </span>

                                @elseif ($producto->stock <= $producto->stock_minimo)

                                    <span class="inline-block w-fit bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-medium">
                                        Stock bajo
                                    </span>

                                @else

                                    <span class="inline-block w-fit bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                                        Stock normal
                                    </span>

                                @endif

                            </div>

                        </td>

                        {{-- ESTADO --}}
                        <td class="p-3">

                            @if ($producto->estado == 'activo')

                                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Activo
                                </span>

                            @else

                                <span class="inline-block bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                                    Inactivo
                                </span>

                            @endif

                        </td>

                        {{-- ACCIONES --}}
                        <td class="p-3">

                            <div class="flex flex-wrap items-center justify-center gap-2">

                                {{-- VER --}}
                                <a href="{{ route('admin.productos-confiteria.show', $producto) }}"
                                   class="bg-[#F28C45] hover:bg-[#E67832] text-white px-3 py-2 rounded-lg text-sm transition">
                                    Ver
                                </a>

                                {{-- EDITAR --}}
                                <a href="{{ route('admin.productos-confiteria.edit', $producto) }}"
                                   class="bg-[#214653] hover:bg-[#102A36] text-white px-3 py-2 rounded-lg text-sm transition">
                                    Editar
                                </a>

                                {{-- DESACTIVAR --}}
                                @if ($producto->estado == 'activo')

                                    <form action="{{ route('admin.productos-confiteria.destroy', $producto) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Estás seguro de que deseas desactivar este producto?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-sm transition">
                                            Desactivar
                                        </button>

                                    </form>

                                {{-- REACTIVAR --}}
                                @elseif ($producto->stock > 0)

                                    <form action="{{ route('admin.productos-confiteria.activar', $producto) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Deseas reactivar este producto?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm transition">
                                            Reactivar
                                        </button>

                                    </form>

                                @else

                                    <span class="text-gray-500 text-xs text-center">
                                        Reponer stock para activar
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="p-8 text-center">

                            <p class="text-gray-500 font-medium">
                                No se encontraron productos.
                            </p>

                            <p class="text-gray-400 text-sm mt-1">
                                Prueba cambiando los filtros o registra un nuevo producto.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINACIÓN --}}
    <div class="mt-6">
        {{ $productos->links() }}
    </div>

</div>

@endsection
