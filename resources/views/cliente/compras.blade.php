<x-layout-cinetec>

    <div class="min-h-screen bg-[#F6F4EF]">

        {{-- ENCABEZADO CON SALUDO PERSONALIZADO --}}
        <header class="bg-[#102A36] px-6 py-10 text-white">
            <div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 sm:flex-row sm:items-center">

                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#F28C45]/20 px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-[#F28C45]">
                        👋 ¡Hola, {{ Auth::user()->name ?? 'Cinéfilo' }}!
                    </span>

                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Mis compras
                    </h1>

                    <p class="mt-2 text-sm text-gray-300">
                        Aquí tienes el historial de tus entradas, combos y comprobantes en CineTec.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    {{-- Contador rápido de compras --}}
                    <div class="rounded-2xl border border-white/10 bg-[#214653]/60 px-5 py-3 text-center">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-300">
                            Total de pedidos
                        </p>
                        <p class="mt-0.5 text-2xl font-black text-[#F28C45]">
                            {{ method_exists($compras, 'total') ? $compras->total() : $compras->count() }}
                        </p>
                    </div>

                    <a href="{{ route('cliente.perfil') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white hover:text-[#102A36]">
                        <span>←</span>
                        <span>Volver a mi perfil</span>
                    </a>
                </div>

            </div>
        </header>


        {{-- CONTENIDO PRINCIPAL --}}
        <main class="mx-auto max-w-6xl px-6 py-10">

            @if ($compras->isEmpty())

                {{-- ESTADO VACÍO AMIGABLE --}}
                <div class="rounded-3xl border border-gray-200/80 bg-white px-6 py-16 text-center shadow-sm">
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#F28C45]/15 text-4xl">
                        🎟️
                    </div>

                    <h2 class="mt-5 text-2xl font-extrabold text-[#102A36]">
                        Aún no tienes compras registradas
                    </h2>

                    <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                        Explora nuestra cartelera de estrenos o arma tu combo favorito en confitería para disfrutar la experiencia CineTec.
                    </p>

                    <div class="mt-7 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('cartelera') }}"
                           class="rounded-xl bg-[#F28C45] px-6 py-3.5 text-sm font-extrabold text-[#102A36] shadow-md transition hover:-translate-y-0.5 hover:bg-[#E67832]">
                             Ver cartelera
                        </a>

                        <a href="{{ route('confiteria') }}"
                           class="rounded-xl bg-[#102A36] px-6 py-3.5 text-sm font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-[#214653]">
                             Ir a confitería
                        </a>
                    </div>
                </div>

            @else

                {{-- CONTENEDOR DE HISTORIAL --}}
                <div class="overflow-hidden rounded-3xl border border-gray-200/80 bg-white shadow-lg">

                    {{-- Barra superior informativa --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 bg-gray-50/70 px-6 py-4">
                        <p class="text-sm font-bold text-[#102A36]">
                            Historial reciente
                        </p>
                        <span class="text-xs font-medium text-gray-500">
                            Haz clic en <strong>Ver ticket</strong> para revisar el detalle de tu comprobante
                        </span>
                    </div>

                    {{-- VISTA DESKTOP: TABLA ESTILIZADA --}}
                    <div class="hidden overflow-x-auto md:block">
                        <table class="w-full text-center text-sm">

                            <thead class="bg-[#102A36] text-xs font-bold uppercase tracking-wider text-white">
                                <tr>
                                    <th class="px-5 py-4 text-center">Fecha y hora</th>
                                    <th class="px-5 py-4 text-center">Detalle / Película</th>
                                    <th class="px-5 py-4 text-center">Entradas</th>
                                    <th class="px-5 py-4 text-center">Confitería</th>
                                    <th class="px-5 py-4 text-center">Total pagado</th>
                                    <th class="px-5 py-4 text-center">Estado</th>
                                    <th class="px-5 py-4 text-center">Comprobante</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach ($compras as $compra)
                                    @php
                                        $pelicula = $peliculas[$compra->id] ?? null;
                                        $entradas = $cantidades[$compra->id] ?? 0;
                                    @endphp

                                    <tr class="transition duration-150 hover:bg-[#F6F4EF]/60">

                                        {{-- FECHA --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            <p class="font-bold text-[#102A36]">
                                                {{ \Carbon\Carbon::parse($compra->created_at)->format('d/m/Y') }}
                                            </p>
                                            <p class="text-xs text-gray-400">
                                                {{ \Carbon\Carbon::parse($compra->created_at)->format('H:i') }} hrs
                                            </p>
                                        </td>

                                        {{-- PELÍCULA O SOLO CONFITERÍA --}}
                                        <td class="px-5 py-4 text-center">
                                            @if ($pelicula)
                                                <span class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#0F9BA8]/15 px-3 py-1.5 text-xs font-bold text-[#0B727C]">
                                                    <span>{{ $pelicula->titulo }}</span>
                                                </span>
                                                </div>
                                            @else
                                                <span class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#F28C45]/15 px-3 py-1.5 text-xs font-bold text-[#B85F25]">
                                                    <span>Solo confitería</span>
                                                </span>
                                            @endif
                                        </td>

                                        {{-- ENTRADAS --}}
                                        <td class="px-5 py-4 text-center">
                                            @if ($entradas > 0)
                                                <span class="inline-flex items-center justify-center gap-1 rounded-lg bg-[#102A36]/10 px-2.5 py-1 text-xs font-extrabold text-[#102A36]">
                                                     {{ $entradas }}
                                                </span>
                                            @else
                                                <span class="text-xs font-medium text-gray-400">—</span>
                                            @endif
                                        </td>

                                        {{-- CONFITERÍA --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-center font-medium text-[#214653]">
                                            S/ {{ number_format($compra->total_confiteria, 2) }}
                                        </td>

                                        {{-- TOTAL --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            <span class="text-base font-extrabold text-[#102A36]">
                                                S/ {{ number_format($compra->monto_total, 2) }}
                                            </span>
                                        </td>

                                        {{-- ESTADO --}}
                                        <td class="px-5 py-4 text-center">
                                            @if ($compra->estado === 'pagada')
                                                <span class="inline-flex items-center justify-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                                    Pagada
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-extrabold text-red-700 ring-1 ring-inset ring-red-600/20">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                                    {{ ucfirst($compra->estado) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- COMPROBANTE --}}
                                        <td class="px-5 py-4 text-center">
                                            <a href="{{ route('comprobante', $compra->id) }}"
                                               class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#F28C45] px-4 py-2 text-xs font-extrabold text-[#102A36] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#E67832]">
                                                <span>🧾</span>
                                                <span>Ver ticket</span>
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    {{-- VISTA MÓVIL: TARJETAS RESPONSIVAS --}}
                    <div class="divide-y divide-gray-100 md:hidden">
                        @foreach ($compras as $compra)
                            @php
                                $pelicula = $peliculas[$compra->id] ?? null;
                                $entradas = $cantidades[$compra->id] ?? 0;
                            @endphp

                            <div class="p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-gray-500">
                                        {{ \Carbon\Carbon::parse($compra->created_at)->format('d/m/Y · H:i') }}
                                    </span>

                                    @if ($compra->estado === 'pagada')
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                            ✓ Pagada
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-bold text-red-700">
                                            {{ ucfirst($compra->estado) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-2">
                                    @if ($pelicula)
                                        <p class="text-base font-extrabold text-[#102A36]">
                                            🎬 {{ $pelicula->titulo }}
                                        </p>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-[#F28C45]/15 px-2.5 py-1 text-xs font-bold text-[#B85F25]">
                                            🍿 Solo confitería
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-3 flex items-center justify-between rounded-xl bg-[#F6F4EF] px-4 py-2.5 text-xs">
                                    <span class="text-gray-600">
                                        Entradas: <strong>{{ $entradas }}</strong> · Confitería: <strong>S/ {{ number_format($compra->total_confiteria, 2) }}</strong>
                                    </span>
                                    <span class="text-sm font-black text-[#102A36]">
                                        S/ {{ number_format($compra->monto_total, 2) }}
                                    </span>
                                </div>

                                <a href="{{ route('comprobante', $compra->id) }}"
                                   class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-[#F28C45] py-2.5 text-xs font-extrabold text-[#102A36] transition hover:bg-[#E67832]">
                                    <span>🧾</span>
                                    <span>Ver comprobante</span>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    {{-- PAGINACIÓN --}}
                    @if (method_exists($compras, 'hasPages') && $compras->hasPages())
                        <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4">
                            {{ $compras->links() }}
                        </div>
                    @endif

                </div>

            @endif

        </main>

    </div>

</x-layout-cinetec>