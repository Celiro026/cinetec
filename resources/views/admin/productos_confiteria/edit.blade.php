
@extends('layouts.admin.app')

@section('title', 'Editar producto')

@section('content')

<div class="mb-6">

    <a href="{{ route('admin.productos-confiteria.index') }}"
       class="text-[#214653] hover:text-[#0F9BA8] transition">
        ← Volver a productos
    </a>

    <h2 class="text-3xl font-bold text-[#102A36] mt-4">
        Editar producto
    </h2>

    <p class="text-gray-500 mt-2">
        Modifica la información del producto seleccionado.
    </p>

</div>

<div class="bg-white rounded-xl shadow p-6">

    <form action="{{ route('admin.productos-confiteria.update', $producto) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Nombre del producto
                </label>

                <input type="text"
                       name="nombre"
                       value="{{ old('nombre', $producto->nombre) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Categoría
                </label>

                <input type="text"
                       name="categoria"
                       value="{{ old('categoria', $producto->categoria) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Precio (S/)
                </label>

                <input type="number"
                       name="precio"
                       value="{{ old('precio', $producto->precio) }}"
                       step="0.01"
                       min="0"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>

            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Stock
                </label>

                <input type="number"
                       name="stock"
                       value="{{ old('stock', $producto->stock) }}"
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
                       value="{{ old('stock_minimo', $producto->stock_minimo) }}"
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

                    <option value="activo" {{ old('estado', $producto->estado) == 'activo' ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="inactivo" {{ old('estado', $producto->estado) == 'inactivo' ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>
            </div>

            <div class="md:col-span-2">

                <label class="block text-[#214653] font-medium mb-3">
                    Imagen actual
                </label>

                @if ($producto->imagen)

                    <img src="{{ asset('storage/' . $producto->imagen) }}"
                         alt="Imagen de {{ $producto->nombre }}"
                         class="w-40 rounded-lg shadow mb-4">

                @else

                    <p class="text-gray-500 mb-4">
                        No hay imagen registrada.
                    </p>

                @endif

                <label class="block text-[#214653] font-medium mb-2">
                    Nueva imagen
                </label>

                <input type="file"
                       name="imagen"
                       accept="image/*"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2">

                <p class="text-gray-500 text-sm mt-2">
                    Si no seleccionas otra imagen, se conservará la actual.
                </p>

            </div>

        </div>

        <div class="flex gap-3 mt-8 pt-6 border-t">

            <button type="submit"
                    class="bg-[#F28C45] hover:bg-[#E67832] text-white px-6 py-2 rounded-lg transition">
                Actualizar producto
            </button>

            <a href="{{ route('admin.productos-confiteria.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg transition">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection
