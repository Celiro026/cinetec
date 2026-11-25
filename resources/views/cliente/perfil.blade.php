<x-layout-cinetec>

    <header class="bg-petroleo px-6 py-6 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">Mi perfil</h1>
            <p>Tus datos y tu actividad en CineTec.</p>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-8">

        <div class="grid gap-6 md:grid-cols-3">

            {{-- Datos del usuario --}}
            <section class="rounded-xl bg-white p-6 shadow md:col-span-2">

                <h2 class="mb-4 text-xl font-bold text-[#102A36]">Datos de la cuenta</h2>

                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="font-semibold text-gray-500">Nombre</dt>
                        <dd class="text-base text-[#102A36]">{{ $usuario->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-500">Correo</dt>
                        <dd class="text-base text-[#102A36]">{{ $usuario->email }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-500">Tipo de cuenta</dt>
                        <dd class="text-base text-[#102A36]">
                            {{ $usuario->hasRole('Administrador') ? 'Administrador' : 'Cliente' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-500">Miembro desde</dt>
                        <dd class="text-base text-[#102A36]">{{ $usuario->created_at->format('d/m/Y') }}</dd>
                    </div>
                </dl>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('cliente.compras') }}"
                       class="rounded-xl bg-[#F28C45] px-6 py-3 font-bold text-[#102A36] transition hover:bg-[#E67832]">
                        Ver mis compras
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-xl border border-[#102A36] px-6 py-3 font-bold text-[#102A36] transition hover:bg-[#102A36] hover:text-white">
                            Cerrar sesión
                        </button>
                    </form>
                </div>

            </section>

            {{-- Resumen de actividad --}}
            <section class="space-y-4">

                <div class="rounded-xl bg-[#102A36] p-6 text-white shadow">
                    <p class="text-sm text-gray-300">Compras realizadas</p>
                    <p class="mt-1 text-3xl font-extrabold">{{ $totalCompras }}</p>
                </div>

                <div class="rounded-xl bg-[#0F9BA8] p-6 text-white shadow">
                    <p class="text-sm">Total gastado</p>
                    <p class="mt-1 text-3xl font-extrabold">S/ {{ number_format($totalGastado, 2) }}</p>
                </div>

            </section>

        </div>

    </main>

</x-layout-cinetec>