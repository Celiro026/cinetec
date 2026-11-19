@extends('layouts.admin.app')

@section('title', 'Registrar película')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.peliculas.index') }}"
            class="text-[#214653] hover:text-[#0F9BA8]">
            ← Volver a películas
        </a>

        <h2 class="text-3xl font-bold text-[#102A36] mt-4">
            Registrar nueva película
        </h2>

        <p class="text-gray-500 mt-2">
            Completa los datos para agregar una película a CineTec.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-8">

        <form action="{{ route('admin.peliculas.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div class="md:col-span-2">
                    <label class="block font-semibold text-[#214653] mb-2">
                        Título
                    </label>
                    <input type="text" name="titulo"
                        value="{{ old('titulo') }}" required
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-[#0F9BA8]">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold text-[#214653] mb-2">
                        Sinopsis
                    </label>
                    <textarea name="sinopsis" rows="4"
                        class="w-full border rounded-lg p-3">{{ old('sinopsis') }}</textarea>
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Género
                    </label>
                    <select name="genero" required class="w-full border rounded-lg p-3">
                        <option value="" disabled selected>Selecciona un género</option>
                        @foreach(['Acción', 'Animación', 'Aventura', 'Ciencia Ficción', 'Comedia', 'Drama', 'Fantasía', 'Musical', 'Romance', 'Suspenso', 'Terror'] as $genero)
                        <option value="{{ $genero }}" {{ old('genero') == $genero ? 'selected' : '' }}>{{ $genero }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Duración (minutos)
                    </label>
                    <input type="number" name="duracion"
                        value="{{ old('duracion') }}" min="1" required
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Director
                    </label>
                    <input type="text" name="director"
                        value="{{ old('director') }}" required
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Clasificación
                    </label>
                    <select name="clasificacion" required class="w-full border rounded-lg p-3">
                        <option value="" disabled selected>Selecciona clasificación</option>
                        <option value="APT" {{ old('clasificacion') == 'APT' ? 'selected' : '' }}>APT</option>
                        <option value="+14" {{ old('clasificacion') == '+14' ? 'selected' : '' }}>+14</option>
                        <option value="+18" {{ old('clasificacion') == '+18' ? 'selected' : '' }}>+18</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Idioma
                    </label>
                    <select name="idioma" required class="w-full border rounded-lg p-3">
                        <option value="" disabled selected>Selecciona un idioma</option>
                        @foreach(['Español', 'Inglés', 'Japonés', 'Francés', 'Portugués', 'Coreano'] as $idioma)
                        <option value="{{ $idioma }}" {{ old('idioma') == $idioma ? 'selected' : '' }}>{{ $idioma }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Modalidad
                    </label>
                    <select name="modalidad" required class="w-full border rounded-lg p-3">
                        <option value="" disabled selected>Selecciona modalidad</option>
                        <option value="doblada" {{ old('modalidad') == 'doblada' ? 'selected' : '' }}>Doblada</option>
                        <option value="subtitulada" {{ old('modalidad') == 'subtitulada' ? 'selected' : '' }}>Subtitulada</option>
                        <option value="original" {{ old('modalidad') == 'original' ? 'selected' : '' }}>Original</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Fecha de estreno
                    </label>
                    <input type="date" name="fecha_estreno"
                        value="{{ old('fecha_estreno') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Estado
                    </label>
                    <select name="estado" required class="w-full border rounded-lg p-3">
                        <option value="activa" {{ old('estado', 'activa') == 'activa' ? 'selected' : '' }}>Activa</option>
                        <option value="inactiva" {{ old('estado') == 'inactiva' ? 'selected' : '' }}>Inactiva</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold text-[#214653] mb-2">
                        Imagen del póster
                    </label>
                    <input type="file" name="imagen_poster"
                        accept="image/*"
                        class="w-full border rounded-lg p-3">
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('admin.peliculas.index') }}"
                    class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                    Cancelar
                </a>

                <button type="submit"
                    class="bg-[#F28C45] hover:bg-[#E67832] text-white px-6 py-3 rounded-lg transition">
                    Guardar película
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
