
{{--
    CINETEC - DETALLE DE USUARIO
    Laboratorio 10: Vistas Blade.
    Laboratorio 12: Modelos Eloquent y Spatie.
    Laboratorio 13: Método show.
--}}

@extends('layouts.admin.app')

@section('title', 'Detalle del usuario')

@section('content')

<h2 class="text-3xl font-bold text-[#102A36] mb-6">
    Detalle del usuario
</h2>

<div class="bg-white rounded-xl shadow p-6 max-w-3xl">

    {{-- Nombre --}}
    <div class="mb-5">
        <p class="text-gray-500 text-sm mb-1">
            Nombre completo
        </p>

        <p class="text-lg font-semibold text-[#102A36]">
            {{ $usuario->name }}
        </p>
    </div>

    {{-- Correo --}}
    <div class="mb-5">
        <p class="text-gray-500 text-sm mb-1">
            Correo electrónico
        </p>

        <p class="font-semibold text-[#102A36]">
            {{ $usuario->email }}
        </p>
    </div>

    {{-- Teléfono --}}
    <div class="mb-5">
        <p class="text-gray-500 text-sm mb-1">
            Teléfono
        </p>

        <p class="font-semibold text-[#102A36]">
            {{ $usuario->telefono ?: 'No registrado' }}
        </p>
    </div>

    {{-- Rol --}}
    <div class="mb-5">
        <p class="text-gray-500 text-sm mb-1">
            Rol del usuario
        </p>

        <p class="font-semibold text-[#102A36]">
            {{ $usuario->getRoleNames()->join(', ') ?: 'Sin rol' }}
        </p>
    </div>

    {{-- Estado --}}
    <div class="mb-5">
        <p class="text-gray-500 text-sm mb-2">
            Estado de la cuenta
        </p>

        @if($usuario->estado === 'activo')

            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                Activo
            </span>

        @else

            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                Inactivo
            </span>

        @endif
    </div>

    {{-- Fecha de registro --}}
    <div class="mb-5">
        <p class="text-gray-500 text-sm mb-1">
            Fecha de registro
        </p>

        <p class="font-semibold text-[#102A36]">
            {{ $usuario->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
        </p>
    </div>

    {{-- Botones --}}
    <div class="flex flex-wrap gap-3 mt-8">

        <a href="{{ route('admin.usuarios.edit', $usuario) }}"
           class="bg-[#F28C45] hover:bg-[#E67832] text-white px-5 py-3 rounded-lg">
            Editar usuario
        </a>

        <a href="{{ route('admin.usuarios.index') }}"
           class="bg-[#214653] hover:bg-[#102A36] text-white px-5 py-3 rounded-lg">
            Volver al listado
        </a>

    </div>

</div>

@endsection
