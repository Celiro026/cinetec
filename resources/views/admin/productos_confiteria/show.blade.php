
@extends('layouts.admin.app')

@section('title', 'Detalle del producto')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>
        <h2 class="text-3xl font-bold text-[#102A36]">
            Detalle del producto
        </h2>

        <p class="text-gray-500 mt-2">
            Información del producto de confitería registrado.
        </p>
    </div>

    <a href="{{ route('admin.productos-confiteria.index') }}"
       class="bg-[#214653] hover:bg-[#102A36] text-white px-5 py-2 rounded-lg transition">
        Volver
    </a>

</div>

<div class="bg-white rounded-xl shadow p-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <p class="text-gray-500 text-sm">Nombre</p>
            <p class="text-[#102A36] font-semibold text-lg">
                {{ $producto->nombre }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Categoría</p>
            <p class="text-[#102A36] font-semibold">
                {{ $producto->categoria }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Precio</p>
            <p class="text-[#102A36] font-semibold">
                S/ {{ number_format($producto->precio, 2) }}
            </p>
        </div>

        <div>
    <p class="text-gray-500 text-sm">Stock disponible</p>

    <p class="text-[#102A36] font-semibold mb-2">
        {{ $producto->stock }} unidades
    </p>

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
</div>

        <div>
            <p class="text-gray-500 text-sm">Stock mínimo</p>
            <p class="text-[#102A36] font-semibold">
                {{ $producto->stock_minimo }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Estado</p>

            @if ($producto->estado == 'activo')
                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                    Activo
                </span>
            @else
                <span class="inline-block bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                    Inactivo
                </span>
            @endif

        </div>

        <div class="md:col-span-2">

            <p class="text-gray-500 text-sm mb-3">Imagen del producto</p>

            @if ($producto->imagen)

                <img src="{{ asset('storage/' . $producto->imagen) }}"
                     alt="Imagen de {{ $producto->nombre }}"
                     class="w-48 rounded-lg shadow">

            @else

                <p class="text-gray-500">
                    No hay imagen registrada.
                </p>

            @endif

        </div>

    </div>

    <div class="border-t mt-8 pt-6">

        <a href="{{ route('admin.productos-confiteria.edit', $producto) }}"
           class="inline-block bg-[#F28C45] hover:bg-[#E67832] text-white px-5 py-2 rounded-lg transition">
            Editar producto
        </a>

    </div>

</div>

@endsection
