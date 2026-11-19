@extends('layouts.admin.app')

@section('title', 'Registrar producto')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.productos-confiteria.index') }}"
       class="inline-flex items-center gap-2 text-[#214653] hover:text-[#0F9BA8] transition">
        ← Volver a productos
    </a>

    <h2 class="text-3xl font-bold text-[#102A36] mt-4">
        Registrar producto
    </h2>

    <p class="text-gray-500 mt-2">
        Registra un nuevo producto para la confitería de CineTec.
    </p>
</div>

<div class="bg-white rounded-xl shadow p-6">

    {{-- Mensajes de validación --}}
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

            {{-- Nombre --}}
            <div>
                <label for="nombre" class="block text-[#214653] font-medium mb-2">
                    Nombre del producto
                </label>

                <input type="text"
                       id="nombre"
                       name="nombre"
                       value="{{ old('nombre') }}"
                       placeholder="Ej. Gaseosa personal"
                       maxlength="100"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('nombre')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Categoría --}}
            <div>
                <label for="categoria" class="block text-[#214653] font-medium mb-2">
                    Categoría
                </label>

                <select id="categoria"
                        name="categoria"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    <option value="">Selecciona una categoría</option>

                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria }}"
                            {{ old('categoria') == $categoria ? 'selected' : '' }}>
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
                <label for="precio" class="block text-[#214653] font-medium mb-2">
                    Precio (S/)
                </label>

                <input type="number"
                       id="precio"
                       name="precio"
                       value="{{ old('precio') }}"
                       placeholder="Ej. 5.50"
                       step="0.01"
                       min="0.01"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('precio')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stock --}}
            <div>
                <label for="stock" class="block text-[#214653] font-medium mb-2">
                    Stock disponible
                </label>

                <input type="number"
                       id="stock"
                       name="stock"
                       value="{{ old('stock', 100) }}"
                       min="0"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('stock')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Stock mínimo --}}
            <div>
                <label for="stock_minimo" class="block text-[#214653] font-medium mb-2">
                    Stock mínimo
                </label>

                <input type="number"
                       id="stock_minimo"
                       name="stock_minimo"
                       value="{{ old('stock_minimo', 10) }}"
                       min="0"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                @error('stock_minimo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Estado --}}
            <div>
                <label for="estado" class="block text-[#214653] font-medium mb-2">
                    Estado
                </label>

                <select id="estado"
                        name="estado"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                    <option value="activo"
                        {{ old('estado', 'activo') == 'activo' ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="inactivo"
                        {{ old('estado') == 'inactivo' ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>

                @error('estado')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Imagen --}}
            <div class="md:col-span-2">
                <label for="imagen" class="block text-[#214653] font-medium mb-2">
                    Imagen del producto
                </label>

                <input type="file"
                       id="imagen"
                       name="imagen"
                       accept=".jpg,.jpeg,.png,.webp"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">

                <p class="text-gray-500 text-sm mt-2">
                    Formatos permitidos: JPG, JPEG, PNG y WEBP.
                    Tamaño máximo: 2 MB.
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
                Guardar producto
            </button>

            <a href="{{ route('admin.productos-confiteria.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-6 py-3 rounded-lg transition">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection