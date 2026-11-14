
{{--
    CINETEC - EDITAR USUARIO
    Laboratorio 10: Blade y Tailwind.
    Laboratorio 12: Eloquent y Spatie.
    Laboratorio 13: Edit y Update.
--}}

@extends('layouts.admin.app')

@section('title', 'Editar usuario')

@section('content')

<h2 class="text-3xl font-bold text-[#102A36] mb-6">
    Editar usuario
</h2>

<div class="bg-white rounded-xl shadow p-6 max-w-3xl">

    {{-- Mostrar errores --}}
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.usuarios.update', $usuario) }}"
          method="POST"
          class="space-y-5">

        @csrf
        @method('PUT')

        {{-- Nombre --}}
        <div>
            <label for="name" class="block font-semibold mb-2">
                Nombre completo
            </label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $usuario->name) }}"
                   maxlength="255"
                   required
                   class="w-full border border-gray-300 rounded-lg p-3">
        </div>

        {{-- Correo --}}
        <div>
            <label for="email" class="block font-semibold mb-2">
                Correo electrónico
            </label>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $usuario->email) }}"
                   maxlength="255"
                   required
                   class="w-full border border-gray-300 rounded-lg p-3">
        </div>

        {{-- Teléfono --}}
        <div>
            <label for="telefono" class="block font-semibold mb-2">
                Teléfono
            </label>

            <input type="text"
                   id="telefono"
                   name="telefono"
                   value="{{ old('telefono', $usuario->telefono) }}"
                   maxlength="15"
                   class="w-full border border-gray-300 rounded-lg p-3">
        </div>

        {{-- Contraseña opcional --}}
        <div>
            <label for="password" class="block font-semibold mb-2">
                Nueva contraseña
            </label>

            <input type="password"
                   id="password"
                   name="password"
                   minlength="8"
                   class="w-full border border-gray-300 rounded-lg p-3">

            <p class="text-gray-500 text-sm mt-1">
                Dejar vacío para conservar la contraseña actual.
            </p>
        </div>

        {{-- Rol Spatie --}}
        <div>
            <label for="rol" class="block font-semibold mb-2">
                Rol del usuario
            </label>

            <select name="rol"
                    id="rol"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3">

                <option value="Cliente"
                    @selected(old('rol', $usuario->getRoleNames()->first()) === 'Cliente')>
                    Cliente
                </option>

                <option value="Administrador"
                    @selected(old('rol', $usuario->getRoleNames()->first()) === 'Administrador')>
                    Administrador
                </option>

            </select>
        </div>

        {{-- Acciones --}}
        <div class="flex flex-wrap gap-3 pt-4">

            <button type="submit"
                    class="bg-[#F28C45] hover:bg-[#E67832] text-white px-6 py-3 rounded-lg">
                Guardar cambios
            </button>

            <a href="{{ route('admin.usuarios.index') }}"
               class="bg-[#214653] hover:bg-[#102A36] text-white px-6 py-3 rounded-lg">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection
