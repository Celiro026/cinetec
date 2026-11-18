@extends('layouts.admin.app')

@section('title', 'Registrar producto')

@section('content')

<div class="mb-6">

    <a href="{{ route('admin.productos-confiteria.index') }}"
        class="text-[#214653] hover:text-[#0F9BA8] transition">
        ← Volver a productos
    </a>

    <h2 class="text-3xl font-bold text-[#102A36] mt-4">
        Registrar producto
    </h2>

    <p class="text-gray-500 mt-2">
        Completa los datos para registrar un nuevo producto de confitería.
    </p>

</div>

<div class="bg-white rounded-xl shadow p-6">

    {{-- CORRECCIÓN: Mostrar errores de validación si ocurren --}}
    @if ($errors->any())
    <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.productos-confiteria.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Nombre del producto
                </label>

                <input type="text"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Categoría
                </label>

                {{-- CORRECCIÓN: Cambiado a select con opciones predefinidas --}}
                <select name="categoria"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    <option value="">
                        Seleccione una categoría
                    </option>

                    <option value="Canchita" {{ old('categoria') == 'Canchita' ? 'selected' : '' }}>
                        Canchita
                    </option>

                    <option value="Bebidas" {{ old('categoria') == 'Bebidas' ? 'selected' : '' }}>
                        Bebidas
                    </option>

                    <option value="Combos" {{ old('categoria') == 'Combos' ? 'selected' : '' }}>
                        Combos
                    </option>

                    <option value="Dulces" {{ old('categoria') == 'Dulces' ? 'selected' : '' }}>
                        Dulces
                    </option>

                    <option value="Snacks" {{ old('categoria') == 'Snacks' ? 'selected' : '' }}>
                        Snacks
                    </option>

                </select>
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Precio (S/)
                </label>

                <input type="number"
                    name="precio"
                    value="{{ old('precio') }}"
                    step="0.01"
                    min="0.01"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Stock
                </label>

                <input type="number"
                    name="stock"
                    value="{{ old('stock', 100) }}"
                    min="0"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Stock mínimo
                </label>

                <input type="number"
                    name="stock_minimo"
                    value="{{ old('stock_minimo', 10) }}"
                    min="0"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Estado
                </label>

                <select name="estado"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    <option value="activo" {{ old('estado', 'activo') == 'activo' ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>
            </div>

            <div class="md:col-span-2">

                <label class="block text-[#214653] font-medium mb-2">
                    Imagen del producto
                </label>

                <input type="file"
                    name="imagen"
                    accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2">

                <p class="text-gray-500 text-sm mt-2">
                    Selecciona una imagen para el producto.
                </p>

            </div>

        </div>

        <div class="flex gap-3 mt-8 pt-6 border-t">

            <button type="submit"
                class="bg-[#F28C45] hover:bg-[#E67832] text-white px-6 py-2 rounded-lg transition">
                Guardar producto
            </button>

            {{-- CORRECCIÓN: Color estandarizado con la paleta del sistema --}}
            <a href="{{ route('admin.productos-confiteria.index') }}"
                class="bg-[#214653] hover:bg-[#102A36] text-white px-6 py-2 rounded-lg transition">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection