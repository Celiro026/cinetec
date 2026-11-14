
{{--
    CINETEC - REGISTRAR FUNCIÓN

    GLAB 10: Vistas Blade y Tailwind CSS.
    GLAB 13: Formulario create y método store.
--}}

@extends('layouts.admin.app')

@section('title', 'Nueva función')

@section('content')

    {{-- TÍTULO --}}
    <h2 class="mb-6 text-3xl font-bold text-[#102A36]">
        Registrar función
    </h2>

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="max-w-3xl rounded-xl bg-white p-6 shadow">

        {{-- ERRORES DE VALIDACIÓN --}}
        @if ($errors->any())

            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">

                <ul class="list-disc pl-5">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- FORMULARIO PARA REGISTRAR UNA NUEVA FUNCIÓN --}}
        <form method="POST"
              action="{{ route('admin.funciones.store') }}"
              class="space-y-5">

            {{-- PROTECCIÓN CSRF --}}
            @csrf

            {{-- SELECCIONAR PELÍCULA --}}
            <div>

                <label for="pelicula_id"
                       class="mb-2 block font-semibold">
                    Película
                </label>

                <select id="pelicula_id"
                        name="pelicula_id"
                        required
                        class="w-full rounded-lg border p-3">

                    <option value="">
                        Seleccione una película
                    </option>

                    @foreach ($peliculas as $pelicula)

                        <option value="{{ $pelicula->id }}"
                                @selected(old('pelicula_id') == $pelicula->id)>

                            {{ $pelicula->titulo }}
                            ({{ $pelicula->duracion }} min)

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- SELECCIONAR SALA --}}
            <div>

                <label for="sala_id"
                       class="mb-2 block font-semibold">
                    Sala
                </label>

                <select id="sala_id"
                        name="sala_id"
                        required
                        class="w-full rounded-lg border p-3">

                    <option value="">
                        Seleccione una sala
                    </option>

                    @foreach ($salas as $sala)

                        <option value="{{ $sala->id }}"
                                @selected(old('sala_id') == $sala->id)>

                            {{ $sala->nombre_sala }}
                            — {{ $sala->tipo_sala }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- FECHA Y HORA DE LA FUNCIÓN --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                {{-- FECHA --}}
                <div>

                    <label for="fecha"
                           class="mb-2 block font-semibold">
                        Fecha
                    </label>

                    <input id="fecha"
                           type="date"
                           name="fecha"
                           min="{{ now()->format('Y-m-d') }}"
                           value="{{ old('fecha') }}"
                           required
                           class="w-full rounded-lg border p-3">

                </div>

                {{-- HORA DE INICIO --}}
                <div>

                    <label for="hora_inicio"
                           class="mb-2 block font-semibold">
                        Hora de inicio
                    </label>

                    <input id="hora_inicio"
                           type="time"
                           name="hora_inicio"
                           value="{{ old('hora_inicio') }}"
                           required
                           class="w-full rounded-lg border p-3">

                </div>

            </div>

            {{-- PRECIO DE ENTRADA --}}
            <div>

                <label for="precio_entrada"
                       class="mb-2 block font-semibold">
                    Precio de entrada (S/)
                </label>

                <input id="precio_entrada"
                       type="number"
                       min="0.01"
                       max="999999.99"
                       step="0.01"
                       name="precio_entrada"
                       value="{{ old('precio_entrada') }}"
                       required
                       class="w-full rounded-lg border p-3">

            </div>

            {{-- INFORMACIÓN SOBRE LA PROGRAMACIÓN --}}
            <p class="text-sm text-gray-500">
                La hora de término se calcula según la duración de la película.
                No se permiten funciones superpuestas en la misma sala.
            </p>

            {{-- BOTONES DEL FORMULARIO --}}
            <div class="flex flex-wrap gap-3 pt-4">

                {{-- GUARDAR --}}
                <button type="submit"
                        class="rounded-lg bg-[#F28C45] px-6 py-3 font-semibold text-white hover:bg-[#E67832]">
                    Guardar función
                </button>

                {{-- CANCELAR --}}
                <a href="{{ route('admin.funciones.index') }}"
                   class="rounded-lg bg-[#214653] px-6 py-3 text-white hover:bg-[#102A36]">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

@endsection
