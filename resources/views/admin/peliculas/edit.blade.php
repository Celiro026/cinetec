@extends('layouts.admin.app')

@section('title', 'Editar película')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- Encabezado -->
    <div class="mb-6">

        <a href="{{ route('admin.peliculas.index') }}"
            class="text-[#214653] hover:text-[#0F9BA8] transition">
            ← Volver a películas
        </a>

        <h2 class="text-3xl font-bold text-[#102A36] mt-4">
            Editar película
        </h2>

        <p class="text-gray-500 mt-2">
            Modifica la información de la película seleccionada.
        </p>

    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow p-8">

        <form action="{{ route('admin.peliculas.update', $pelicula) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Título -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-[#214653] mb-2">
                        Título
                    </label>

                    <input type="text" name="titulo"
                        value="{{ old('titulo', $pelicula->titulo) }}"
                        required
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-[#0F9BA8] focus:outline-none">
                </div>

                <!-- Sinopsis -->
                <div class="md:col-span-2">
                    <label class="block font-semibold text-[#214653] mb-2">
                        Sinopsis
                    </label>

                    <textarea name="sinopsis" rows="4"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-[#0F9BA8] focus:outline-none">{{ old('sinopsis', $pelicula->sinopsis) }}</textarea>
                </div>

                <!-- Género -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Género
                    </label>

                    <select name="genero" required class="w-full border border-gray-300 rounded-lg p-3">
                        @foreach(['Acción', 'Animación', 'Aventura', 'Ciencia Ficción', 'Comedia', 'Drama', 'Fantasía', 'Musical', 'Romance', 'Suspenso', 'Terror'] as $genero)
                        <option value="{{ $genero }}" {{ old('genero', $pelicula->genero) == $genero ? 'selected' : '' }}>
                            {{ $genero }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Duración -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Duración (minutos)
                    </label>

                    <input type="number" name="duracion"
                        value="{{ old('duracion', $pelicula->duracion) }}"
                        min="1" required
                        class="w-full border border-gray-300 rounded-lg p-3">
                </div>

                <!-- Director -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Director
                    </label>

                    <input type="text" name="director"
                        value="{{ old('director', $pelicula->director) }}"
                        required
                        class="w-full border border-gray-300 rounded-lg p-3">
                </div>

                <!-- Clasificación -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Clasificación
                    </label>

                    <select name="clasificacion" required class="w-full border border-gray-300 rounded-lg p-3">
                        <option value="APT" {{ old('clasificacion', $pelicula->clasificacion) == 'APT' ? 'selected' : '' }}>APT</option>
                        <option value="+14" {{ old('clasificacion', $pelicula->clasificacion) == '+14' ? 'selected' : '' }}>+14</option>
                        <option value="+18" {{ old('clasificacion', $pelicula->clasificacion) == '+18' ? 'selected' : '' }}>+18</option>
                    </select>
                </div>

                <!-- Idioma -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Idioma
                    </label>

                    <select name="idioma" required class="w-full border border-gray-300 rounded-lg p-3">
                        @foreach(['Español', 'Inglés', 'Japonés', 'Francés', 'Portugués', 'Coreano'] as $idioma)
                        <option value="{{ $idioma }}" {{ old('idioma', $pelicula->idioma) == $idioma ? 'selected' : '' }}>
                            {{ $idioma }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Modalidad -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Modalidad
                    </label>

                    <select name="modalidad" required
                        class="w-full border border-gray-300 rounded-lg p-3">
                        <option value="doblada" {{ old('modalidad', $pelicula->modalidad) == 'doblada' ? 'selected' : '' }}>
                            Doblada
                        </option>
                        <option value="subtitulada" {{ old('modalidad', $pelicula->modalidad) == 'subtitulada' ? 'selected' : '' }}>
                            Subtitulada
                        </option>
                        <option value="original" {{ old('modalidad', $pelicula->modalidad) == 'original' ? 'selected' : '' }}>
                            Original
                        </option>
                    </select>
                </div>

                <!-- Fecha de estreno -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Fecha de estreno
                    </label>

                    <input type="date" name="fecha_estreno"
                        value="{{ old('fecha_estreno', $pelicula->fecha_estreno?->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg p-3">
                </div>

                <!-- Estado -->
                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Estado
                    </label>

                    <select name="estado" required
                        class="w-full border border-gray-300 rounded-lg p-3">

                        <option value="activa" {{ old('estado', $pelicula->estado) == 'activa' ? 'selected' : '' }}>
                            Activa
                        </option>

                        <option value="inactiva" {{ old('estado', $pelicula->estado) == 'inactiva' ? 'selected' : '' }}>
                            Inactiva
                        </option>

                    </select>
                </div>

                <!-- Imagen -->
                <div class="md:col-span-2">

                    <label class="block font-semibold text-[#214653] mb-2">
                        Imagen del póster
                    </label>

                    @if ($pelicula->imagen_poster)
                    <div class="mb-3">
                        <p class="text-sm text-gray-500 mb-2">
                            Imagen actual:
                        </p>

                        <img src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
                            alt="Póster de {{ $pelicula->titulo }}"
                            class="w-32 h-44 object-cover rounded-lg shadow">
                    </div>
                    @endif

                    <input type="file" name="imagen_poster"
                        accept="image/*"
                        class="w-full border border-gray-300 rounded-lg p-3">

                    <p class="text-sm text-gray-500 mt-2">
                        Si no seleccionas otra imagen, se conservará la actual.
                    </p>

                </div>

            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('admin.peliculas.index') }}"
                    class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 transition">
                    Cancelar
                </a>

                <button type="submit"
                    class="bg-[#F28C45] hover:bg-[#E67832] text-white px-6 py-3 rounded-lg transition">
                    Actualizar película
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
