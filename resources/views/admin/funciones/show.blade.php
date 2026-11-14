
{{--
    CINETEC - DETALLE DE FUNCIÓN

    GLAB 10: Vistas Blade y Tailwind CSS.
    GLAB 12: Relaciones Eloquent belongsTo.
    GLAB 13: Método show del CRUD.
--}}

@extends('layouts.admin.app')

@section('title', 'Detalle de función')

@section('content')

    {{-- TÍTULO --}}
    <h2 class="mb-6 text-3xl font-bold text-[#102A36]">
        Detalle de función
    </h2>

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="max-w-3xl rounded-xl bg-white p-6 shadow">

        {{-- INFORMACIÓN DE LA FUNCIÓN --}}
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- PELÍCULA --}}
            <div>

                <dt class="text-sm text-gray-500">
                    Película
                </dt>

                <dd class="font-bold">
                    {{ $funcione->pelicula?->titulo ?? 'No disponible' }}
                </dd>

            </div>

            {{-- SALA --}}
            <div>

                <dt class="text-sm text-gray-500">
                    Sala
                </dt>

                <dd class="font-bold">
                    {{ $funcione->sala?->nombre_sala ?? 'No disponible' }}
                </dd>

            </div>

            {{-- FECHA --}}
            <div>

                <dt class="text-sm text-gray-500">
                    Fecha
                </dt>

                <dd class="font-bold">
                    {{ \Carbon\Carbon::parse($funcione->fecha)->format('d/m/Y') }}
                </dd>

            </div>

            {{-- HORARIO --}}
            <div>

                <dt class="text-sm text-gray-500">
                    Horario
                </dt>

                <dd class="font-bold">
                    {{ substr($funcione->hora_inicio, 0, 5) }}
                    –
                    {{ $funcione->hora_fin
                        ? substr($funcione->hora_fin, 0, 5)
                        : 'No registrado' }}
                </dd>

            </div>

            {{-- PRECIO DE ENTRADA --}}
            <div>

                <dt class="text-sm text-gray-500">
                    Precio de entrada
                </dt>

                <dd class="font-bold">
                    S/ {{ number_format($funcione->precio_entrada, 2) }}
                </dd>

            </div>

            {{-- ESTADO --}}
            <div>

                <dt class="text-sm text-gray-500">
                    Estado
                </dt>

                <dd class="font-bold">
                    {{ ucfirst($funcione->estado) }}
                </dd>

            </div>

            {{-- ENTRADAS REGISTRADAS --}}
            <div>

                <dt class="text-sm text-gray-500">
                    Entradas registradas
                </dt>

                <dd class="font-bold">
                    {{ $entradasVendidas }}
                </dd>

            </div>

        </dl>

        {{-- BOTONES DE NAVEGACIÓN --}}
        <div class="mt-8 flex flex-wrap gap-3">

            {{-- EDITAR SOLO SI ESTÁ ACTIVA Y SIN ENTRADAS --}}
            @if ($funcione->estado === 'activa' && $entradasVendidas === 0)

                <a href="{{ route('admin.funciones.edit', $funcione) }}"
                   class="rounded-lg bg-[#F28C45] px-6 py-3 text-white hover:bg-[#E67832]">
                    Editar
                </a>

            @endif

            {{-- VOLVER AL LISTADO --}}
            <a href="{{ route('admin.funciones.index') }}"
               class="rounded-lg bg-[#214653] px-6 py-3 text-white hover:bg-[#102A36]">
                Volver al listado
            </a>

        </div>

    </div>

@endsection
