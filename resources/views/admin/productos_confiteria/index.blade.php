
@extends('layouts.admin.app')

@section('title', 'Administrar productos de confitería')

@section('content')

<h2 class="text-3xl font-bold text-[#102A36] mb-6">
    Administración de productos de confitería
</h2>

<div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between items-center mb-6">

        <h3 class="text-xl font-semibold text-[#214653]">
            Productos registrados
        </h3>

        <a href="{{ route('admin.productos-confiteria.create') }}"
           class="bg-[#F28C45] text-white px-5 py-2 rounded-lg hover:bg-[#E67832] transition">
            + Registrar producto
        </a>

    </div>

    <p class="text-gray-600 mb-4">
        {{ $productos->total() }} productos encontrados.
    </p>

    <form action="{{ route('admin.productos-confiteria.index') }}"
          method="GET"
          class="flex gap-2 mb-5">

        <input
            type="search"
            name="buscar"
            placeholder="Buscar producto..."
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
                    <th class="p-3">Nombre</th>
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

                        <td class="p-3">
                            {{ $producto->nombre }}
                        </td>

                        <td class="p-3">
                            {{ $producto->categoria }}
                        </td>

                        <td class="p-3">
                            S/ {{ number_format($producto->precio, 2) }}
                        </td>

                       <td class="p-3">

    {{ $producto->stock }}

    @if ($producto->stock == 0)

        <span style="background-color: #FEE2E2; color: #B91C1C; padding: 5px 12px; border-radius: 20px; font-size: 13px;">
            Agotado
        </span>

    @elseif ($producto->stock <= $producto->stock_minimo)

        <span style="background-color: #FFEDD5; color: #C2410C; padding: 5px 12px; border-radius: 20px; font-size: 13px;">
            Stock bajo
        </span>

    @else

        <span style="background-color: #DCFCE7; color: #15803D; padding: 5px 12px; border-radius: 20px; font-size: 13px;">
            Stock normal
        </span>

    @endif

</td>

                        <td class="p-3">

                            @if ($producto->estado == 'activo')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Activo
                                </span>
                            @else
                                <span class="bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                                    Inactivo
                                </span>
                            @endif

                        </td>

                        <td class="p-3">

                            <div class="flex items-center justify-center gap-3">

                                <a href="{{ route('admin.productos-confiteria.show', $producto) }}"
                                   class="bg-[#F28C45] hover:bg-[#E67832] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                    Ver
                                </a>

                                <a href="{{ route('admin.productos-confiteria.edit', $producto) }}"
                                   class="bg-[#214653] hover:bg-[#102A36] text-white px-4 py-2 rounded-lg text-sm transition whitespace-nowrap">
                                    Editar
                                </a>

                                @if ($producto->estado == 'activo')

                                    <form action="{{ route('admin.productos-confiteria.destroy', $producto) }}"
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
                        <td colspan="6" class="p-5 text-center text-gray-500">
                            No hay productos registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">
        {{ $productos->links() }}
    </div>

</div>

@endsection
