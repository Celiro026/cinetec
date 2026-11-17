{{--
    CINETEC - REGISTRAR USUARIO
    Laboratorio 10: Blade y Tailwind.
    Laboratorio 13: Formulario create y store.
--}}

@extends('layouts.admin.app')

@section('title', 'Registrar usuario')

@section('content')

{{-- CORRECCIÓN: Enlace de regreso estandarizado con otros CRUDs --}}
<div class="mb-6">
    <a href="{{ route('admin.usuarios.index') }}"
        class="text-[#214653] hover:text-[#0F9BA8] transition block mb-4">
        ← Volver a usuarios
    </a>

    <h2 class="text-3xl font-bold text-[#102A36]">
        Registrar usuario
    </h2>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-3xl">

    {{-- Errores --}}
    @if($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('admin.usuarios.store') }}"
        method="POST"
        class="space-y-5">

        @csrf

        {{-- Nombre --}}
        <div>
            <label for="name" class="block font-semibold mb-2">
                Nombre completo
            </label>

            <input type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                maxlength="255"
                required
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
        </div>

        {{-- Correo --}}
        <div>
            <label for="email" class="block font-semibold mb-2">
                Correo electrónico
            </label>

            <input type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                maxlength="255"
                required
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Contraseña --}}
            <div>
                <label for="password" class="block font-semibold mb-2">
                    Contraseña
                </label>

                <input type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">

                <p class="text-gray-500 text-sm mt-1">
                    Mínimo 8 caracteres.
                </p>
            </div>

            {{-- CORRECCIÓN: Campo de confirmación de contraseña --}}
            <div>
                <label for="password_confirmation" class="block font-semibold mb-2">
                    Confirmar contraseña
                </label>

                <input type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
            </div>
        </div>

        {{-- Teléfono --}}
        <div>
            <label for="telefono" class="block font-semibold mb-2">
                Teléfono (opcional)
            </label>

            {{-- CORRECCIÓN: type="tel", maxlength="9", y un pattern para exigir solo 9 números --}}
            <input type="tel"
                id="telefono"
                name="telefono"
                value="{{ old('telefono') }}"
                maxlength="9"
                pattern="[0-9]{9}"
                title="El teléfono debe tener exactamente 9 dígitos numéricos"
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8]">
        </div>

        {{-- Rol --}}
        <div>
            <label for="rol" class="block font-semibold mb-2">
                Rol del usuario
            </label>

            <select name="rol"
                id="rol"
                required
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0F9BA8] bg-white">

                <option value="">Seleccione un rol</option>

                <option value="Cliente"
                    @selected(old('rol')==='Cliente' )>
                    Cliente
                </option>

                <option value="Administrador"
                    @selected(old('rol')==='Administrador' )>
                    Administrador
                </option>

            </select>
        </div>

        {{-- Botones --}}
        {{-- CORRECCIÓN: Línea divisoria igual a confitería --}}
        <div class="flex flex-wrap gap-3 pt-6 mt-8 border-t">

            <button type="submit"
                class="bg-[#F28C45] hover:bg-[#E67832] text-white px-6 py-2 rounded-lg transition">
                Guardar usuario
            </button>

            <a href="{{ route('admin.usuarios.index') }}"
                class="bg-[#214653] hover:bg-[#102A36] text-white px-6 py-2 rounded-lg transition flex items-center">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection