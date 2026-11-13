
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
                    <input type="text" name="genero"
                           value="{{ old('genero') }}" required
                           class="w-full border rounded-lg p-3">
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
                    <input type="text" name="clasificacion"
                           value="{{ old('clasificacion') }}" required
                           class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Idioma
                    </label>
                    <input type="text" name="idioma"
                           value="{{ old('idioma') }}" required
                           class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">
                        Modalidad
                    </label>
                    <select name="modalidad" required
                            class="w-full border rounded-lg p-3">
                        <option value="doblada">Doblada</option>
                        <option value="subtitulada">Subtitulada</option>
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
                    <select name="estado" required
                            class="w-full border rounded-lg p-3">
                        <option value="activa">Activa</option>
                        <option value="inactiva">Inactiva</option>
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
