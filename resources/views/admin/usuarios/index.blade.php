
{{--
    CINETEC - ADMINISTRACIÓN DE USUARIOS
    Laboratorio 10: Blade y Tailwind.
    Laboratorio 12: Eloquent y roles Spatie.
    Laboratorio 13: Listado, búsqueda y CRUD.
--}}

@extends('layouts.admin.app')

@section('title', 'Administrar usuarios')

@section('content')

<h2 class="text-3xl font-bold text-[#102A36] mb-6">
    Administración de usuarios
</h2>

<div class="bg-white rounded-xl shadow p-6">

    {{-- Encabezado --}}
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

        <h3 class="text-xl font-semibold text-[#214653]">
            Usuarios registrados
        </h3>

        <a href="{{ route('admin.usuarios.create') }}"
           class="bg-[#F28C45] hover:bg-[#E67832] text-white px-5 py-2 rounded-lg transition">
            + Registrar usuario
        </a>

    </div>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    {{-- Mensaje de error --}}
    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Buscador --}}
    <form action="{{ route('admin.usuarios.index') }}"
          method="GET"
          class="flex flex-wrap gap-3 mb-6">

        <input type="search"
               name="buscar"
               value="{{ request('buscar') }}"
               placeholder="Buscar por nombre o correo..."
               class="flex-1 min-w-48 border border-gray-300 rounded-lg px-4 py-2">

        <button type="submit"
                class="bg-[#214653] hover:bg-[#102A36] text-white px-5 py-2 rounded-lg">
            Buscar
        </button>

        <a href="{{ route('admin.usuarios.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-lg">
            Limpiar
        </a>

    </form>

    {{-- Total de registros --}}
    <p class="text-gray-600 mb-4">
        Total de usuarios encontrados:
        <strong>{{ $usuarios->total() }}</strong>
    </p>

    {{-- Tabla --}}
    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-[#102A36] text-white">
                <tr>
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Correo</th>
                    <th class="p-3">Rol</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($usuarios as $usuario)

                    <tr class="border-b hover:bg-gray-50">

                        {{-- Nombre --}}
                        <td class="p-3 font-medium">
                            {{ $usuario->name }}
                        </td>

                        {{-- Correo --}}
                        <td class="p-3">
                            {{ $usuario->email }}
                        </td>

                        {{-- Rol Spatie --}}
                        <td class="p-3">

                            @if($usuario->hasRole('Administrador'))

                                <span class="inline-block bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">
                                    Administrador
                                </span>

                            @elseif($usuario->hasRole('Cliente'))

                                <span class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                    Cliente
                                </span>

                            @else

                                <span class="inline-block bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                                    Sin rol
                                </span>

                            @endif

                        </td>

                        {{-- Estado --}}
                        <td class="p-3">

                            @if($usuario->estado === 'activo')

                                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Activo
                                </span>

                            @else

                                <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                    Inactivo
                                </span>

                            @endif

                        </td>

                        {{-- Acciones --}}
                        <td class="p-3">

                            <div class="flex flex-wrap items-center justify-center gap-2">

                                {{-- Ver --}}
                                <a href="{{ route('admin.usuarios.show', $usuario) }}"
                                   class="bg-[#F28C45] hover:bg-[#E67832] text-white px-4 py-2 rounded-lg text-sm">
                                    Ver
                                </a>

                                {{-- Editar --}}
                                <a href="{{ route('admin.usuarios.edit', $usuario) }}"
                                   class="bg-[#214653] hover:bg-[#102A36] text-white px-4 py-2 rounded-lg text-sm">
                                    Editar
                                </a>

                                {{-- Desactivar --}}
                                @if($usuario->estado === 'activo')

                                    @if(auth()->id() !== $usuario->id)

                                        <form action="{{ route('admin.usuarios.destroy', $usuario) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('¿Deseas desactivar este usuario?')"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                                                Desactivar
                                            </button>

                                        </form>

                                    @else

                                        <span class="text-xs text-gray-500">
                                            Tu cuenta
                                        </span>

                                    @endif

                                @else

                                    {{-- Activar usuario inactivo --}}
                                    <form action="{{ route('admin.usuarios.activar', $usuario) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                onclick="return confirm('¿Deseas reactivar este usuario?')"
                                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                                            Activar
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            class="p-6 text-center text-gray-500">
                            No se encontraron usuarios registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Paginación --}}
    <div class="mt-6">
        {{ $usuarios->withQueryString()->links() }}
    </div>

</div>

@endsection
