@extends('layouts.admin.app')

@section('title', 'Detalle de sala')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.salas.index') }}"
                class="text-[#214653] hover:text-[#0F9BA8]">
                ← Volver a salas
            </a>
            <h2 class="text-3xl font-bold text-[#102A36] mt-4">
                {{ $sala->nombre_sala }}
            </h2>
        </div>

        <a href="{{ route('admin.salas.edit', $sala) }}"
            class="bg-[#0F9BA8] hover:bg-[#0c828d] text-white px-5 py-2.5 rounded-lg font-semibold transition">
            Editar sala
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-8 space-y-6">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div class="rounded-lg bg-[#F6F4EF] p-4">
                <p class="text-gray-500">Tipo</p>
                <p class="text-lg font-bold text-[#102A36]">{{ $sala->tipo_sala }}</p>
            </div>
            <div class="rounded-lg bg-[#F6F4EF] p-4">
                <p class="text-gray-500">Distribución</p>
                <p class="text-lg font-bold text-[#102A36]">{{ $sala->filas }} × {{ $sala->columnas }}</p>
            </div>
            <div class="rounded-lg bg-[#F6F4EF] p-4">
                <p class="text-gray-500">Capacidad</p>
                <p class="text-lg font-bold text-[#102A36]">{{ $sala->capacidad }} asientos</p>
            </div>
            <div class="rounded-lg bg-[#F6F4EF] p-4">
                <p class="text-gray-500">Funciones</p>
                <p class="text-lg font-bold text-[#102A36]">{{ $sala->funciones_count }}</p>
            </div>
        </div>

        {{-- Mapa de butacas --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h3 class="mb-5 text-xl font-bold text-[#102A36]">
                Mapa de la sala
            </h3>

            <div class="mb-8 rounded-lg bg-[#214653] p-3 text-center text-sm font-bold tracking-[0.3em] text-white shadow-inner">
                P A N T A L L A
            </div>

            <div class="space-y-3">
                @php
                $letras = ['A', 'B', 'C', 'D', 'E', 'F'];
                $bloqueados = $sala->asientos_bloqueados ?? [];
                @endphp
                @for ($f = 0; $f < $sala->filas; $f++)
                    <div class="flex items-center justify-center gap-2">
                        <span class="w-6 text-center text-sm font-bold text-[#102A36]">
                            {{ $letras[$f] ?? '' }}
                        </span>
                        @for ($c = 1; $c <= $sala->columnas; $c++)
                            @php($codigo = ($letras[$f] ?? '') . $c)
                            @php($inactivo = in_array($codigo, $bloqueados))
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg text-xs font-semibold
                                {{ $inactivo ? 'bg-gray-400 text-white' : 'border border-[#0F9BA8] bg-blue-50 text-[#102A36]' }}">
                                {{ $c }}
                            </span>
                            @endfor
                    </div>
                    @endfor
            </div>

            {{-- Leyenda --}}
            <div class="mt-7 flex flex-wrap justify-center gap-5 text-xs text-gray-600">
                <div class="flex items-center gap-2">
                    <span class="h-4 w-4 rounded bg-[#0F9BA8]"></span>
                    Disponible
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-4 w-4 rounded bg-gray-400"></span>
                    Desactivado
                </div>
            </div>
        </div>

    </div>

</div>

@endsection