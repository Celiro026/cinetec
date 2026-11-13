
@extends('layouts.admin.app')

@section('title', 'Detalle de película')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>
        <h2 class="text-3xl font-bold text-[#102A36]">
            Detalle de película
        </h2>

        <p class="text-gray-500 mt-2">
            Información de la película registrada.
        </p>
    </div>

    <a href="{{ route('admin.peliculas.index') }}"
       class="bg-[#214653] hover:bg-[#102A36] text-white px-5 py-2 rounded-lg transition">
        Volver
    </a>

</div>

<div class="bg-white rounded-xl shadow p-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <p class="text-gray-500 text-sm">Título</p>
            <p class="text-[#102A36] font-semibold text-lg">
                {{ $pelicula->titulo }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Género</p>
            <p class="text-[#102A36] font-semibold">
                {{ $pelicula->genero }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Duración</p>
            <p class="text-[#102A36] font-semibold">
                {{ $pelicula->duracion }} minutos
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Director</p>
            <p class="text-[#102A36] font-semibold">
                {{ $pelicula->director }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Clasificación</p>
            <p class="text-[#102A36] font-semibold">
                {{ $pelicula->clasificacion }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Idioma</p>
            <p class="text-[#102A36] font-semibold">
                {{ $pelicula->idioma }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Modalidad</p>
            <p class="text-[#102A36] font-semibold">
                {{ $pelicula->modalidad }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Fecha de estreno</p>
            <p class="text-[#102A36] font-semibold">
                {{ $pelicula->fecha_estreno }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Estado</p>

            @if ($pelicula->estado == 'activa')
                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                    Activa
                </span>
            @else
                <span class="inline-block bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                    Inactiva
                </span>
            @endif
        </div>

        <div class="md:col-span-2">
            <p class="text-gray-500 text-sm mb-2">Sinopsis</p>
            <p class="text-gray-700 leading-relaxed">
                {{ $pelicula->sinopsis }}
            </p>
        </div>

        @if ($pelicula->imagen_poster)
            <div class="md:col-span-2">
                <p class="text-gray-500 text-sm mb-3">Póster</p>

                <img src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
                     alt="Póster de {{ $pelicula->titulo }}"
                     class="w-48 rounded-lg shadow">
            </div>
        @endif

    </div>

    <div class="border-t mt-8 pt-6">

        <a href="{{ route('admin.peliculas.edit', $pelicula) }}"
           class="inline-block bg-[#F28C45] hover:bg-[#E67832] text-white px-5 py-2 rounded-lg transition">
            Editar película
        </a>

    </div>

</div>

@endsection