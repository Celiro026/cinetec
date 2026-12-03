<x-layout-cinetec>

    {{-- Iniciales para el avatar --}}
    @php
        $partes = preg_split('/\s+/', trim($usuario->name));
        $iniciales = mb_strtoupper(
            mb_substr($partes[0], 0, 1) . (isset($partes[1]) ? mb_substr($partes[1], 0, 1) : '')
        );
        $esAdmin = $usuario->hasRole('Administrador');
    @endphp

    <div class="min-h-screen bg-[#F6F4EF]">

        {{-- BANNER DEL PERFIL --}}
        <section class="bg-[#102A36] px-5 py-10 text-white sm:py-14">
            <div class="mx-auto flex max-w-6xl flex-col items-start gap-5 sm:flex-row sm:items-center">

                {{-- Avatar con iniciales --}}
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-[#F28C45] text-3xl font-extrabold text-[#102A36]">
                    {{ $iniciales }}
                </div>

                <div>
                    <span class="mb-2 inline-block rounded-full bg-[#F28C45]/20 px-4 py-1 text-xs font-bold uppercase tracking-wider text-[#F28C45]">
                        {{ $esAdmin ? 'Administrador' : 'Cliente' }}
                    </span>

                    <h1 class="text-3xl font-extrabold sm:text-4xl">
                        {{ $usuario->name }}
                    </h1>

                    <p class="mt-1 text-sm text-gray-300">
                        {{ $usuario->email }}
                    </p>
                </div>

            </div>
        </section>


        {{-- CONTENIDO --}}
        <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">

            <div class="grid items-start gap-6 lg:grid-cols-3">

                {{-- DATOS DE LA CUENTA --}}
                <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm lg:col-span-2">

                    <h2 class="text-xl font-extrabold text-[#102A36]">
                        Datos de la cuenta
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Información registrada con la que ingresas a CineTec.
                    </p>

                    <dl class="mt-6 grid gap-4 sm:grid-cols-2">

                        <div class="rounded-xl bg-[#F6F4EF] p-4">
                            <dt class="text-xs font-bold uppercase tracking-wide text-gray-500">Nombre completo</dt>
                            <dd class="mt-1 font-semibold text-[#102A36]">{{ $usuario->name }}</dd>
                        </div>

                        <div class="rounded-xl bg-[#F6F4EF] p-4">
                            <dt class="text-xs font-bold uppercase tracking-wide text-gray-500">Correo electrónico</dt>
                            <dd class="mt-1 break-all font-semibold text-[#102A36]">{{ $usuario->email }}</dd>
                        </div>

                        <div class="rounded-xl bg-[#F6F4EF] p-4">
                            <dt class="text-xs font-bold uppercase tracking-wide text-gray-500">Tipo de cuenta</dt>
                            <dd class="mt-1 font-semibold text-[#102A36]">{{ $esAdmin ? 'Administrador' : 'Cliente' }}</dd>
                        </div>

                        <div class="rounded-xl bg-[#F6F4EF] p-4">
                            <dt class="text-xs font-bold uppercase tracking-wide text-gray-500">Miembro desde</dt>
                            <dd class="mt-1 font-semibold text-[#102A36]">{{ $usuario->created_at->format('d/m/Y') }}</dd>
                        </div>

                    </dl>

                </section>


                {{-- ACCESOS RÁPIDOS --}}
                <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                    <h2 class="text-xl font-extrabold text-[#102A36]">
                        Accesos rápidos
                    </h2>

                    <div class="mt-5 flex flex-col gap-3">

                        <a href="{{ route('cliente.compras') }}"
                           class="rounded-xl bg-[#F28C45] px-5 py-3 text-center font-bold text-[#102A36] transition hover:bg-[#E67832]">
                            Mis compras
                        </a>

                        <a href="{{ route('cartelera') }}"
                           class="rounded-xl bg-[#102A36] px-5 py-3 text-center font-bold text-white transition hover:bg-[#214653]">
                            Ver cartelera
                        </a>

                        <a href="{{ route('confiteria') }}"
                           class="rounded-xl border border-gray-200 bg-white px-5 py-3 text-center font-bold text-[#214653] transition hover:border-[#F28C45]">
                            Ir a confitería
                        </a>

                        @if ($esAdmin)
                            <a href="{{ route('admin.peliculas.index') }}"
                               class="rounded-xl border border-gray-200 bg-white px-5 py-3 text-center font-bold text-[#214653] transition hover:border-[#F28C45]">
                                Panel de administración
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-xl border border-red-200 px-5 py-3 font-bold text-red-600 transition hover:bg-red-50">
                                Cerrar sesión
                            </button>
                        </form>

                    </div>

                </section>

            </div>

        </main>

    </div>

</x-layout-cinetec>