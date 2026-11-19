
@extends('layouts.admin.app')

@section('title', 'Editar producto')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.productos-confiteria.index') }}"
       class="inline-flex items-center gap-2 text-[#214653] hover:text-[#0F9BA8] transition">
        ← Volver a productos
    </a>

    <h2 class="text-3xl font-bold text-[#102A36] mt-4">
        Editar producto
    </h2>

    <p class="text-gray-500 mt-2">
        Actualiza la información del producto seleccionado.
    </p>
</div>

<div class="bg-white rounded-xl shadow p-6">

    <form action="{{ route('admin.productos-confiteria.update', $producto) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Mensajes de validación --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-700">
                <p class="font-semibold mb-2">
                    Revisa los siguientes errores:
                </p>

                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Nombre --}}
            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Nombre del producto
                </label>

                <input type="text"
                       name="nombre"
                       value="{{ old('nombre', $producto->nombre) }}"
                       maxlength="100"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('nombre')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Categoría --}}
            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Categoría
                </label>

                <select name="categoria"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria }}"
                            {{ old('categoria', $producto->categoria) == $categoria ? 'selected' : '' }}>
                            {{ $categoria }}
                        </option>
                    @endforeach

                </select>

                @error('categoria')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Precio --}}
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
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('precio')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stock --}}
            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Stock disponible
                </label>

                <input type="number"
                       name="stock"
                       value="{{ old('stock', $producto->stock) }}"
                       min="0"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('stock')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stock mínimo --}}
            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Stock mínimo
                </label>

                <input type="number"
                       name="stock_minimo"
                       value="{{ old('stock_minimo', $producto->stock_minimo) }}"
                       min="0"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('stock_minimo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Estado --}}
            <div>
                <label class="block text-[#214653] font-medium mb-2">
                    Estado
                </label>

                <select name="estado"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    <option value="activo"
                        {{ old('estado', $producto->estado) == 'activo' ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="inactivo"
                        {{ old('estado', $producto->estado) == 'inactivo' ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>

                @error('estado')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Imagen actual --}}
            <div class="md:col-span-2">
                <label class="block text-[#214653] font-medium mb-3">
                    Imagen actual
                </label>

                @if ($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}"
                         alt="Imagen de {{ $producto->nombre }}"
                         class="w-40 h-40 object-cover rounded-xl shadow mb-4">
                @else
                    <p class="text-gray-500 mb-4">
                        Este producto todavía no tiene una imagen registrada.
                    </p>
                @endif

                <label class="block text-[#214653] font-medium mb-2">
                    Seleccionar nueva imagen
                </label>

                <input type="file"
                       name="imagen"
                       accept=".jpg,.jpeg,.png,.webp"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">

                <p class="text-gray-500 text-sm mt-2">
                    Si no seleccionas otra imagen, se conservará la actual.
                    Formatos permitidos: JPG, JPEG, PNG y WEBP. Máximo 2 MB.
                </p>

                @error('imagen')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Botones --}}
        <div class="flex flex-wrap gap-3 mt-8 pt-6 border-t">

            <button type="submit"
                    class="bg-[#F28C45] hover:bg-[#E67832] text-white font-semibold px-6 py-3 rounded-lg transition">
                Actualizar producto
            </button>

            <a href="{{ route('admin.productos-confiteria.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-6 py-3 rounded-lg transition">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection
