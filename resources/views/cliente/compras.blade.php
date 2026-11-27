<x-layout-cinetec>

    <header class="bg-petroleo px-6 py-6 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">Mis compras</h1>
            <p>Historial de tus entradas y productos de confitería.</p>

                        <a href="{{ route('cliente.perfil') }}"
               class="mt-4 inline-block rounded-xl border border-white px-5 py-2 text-sm font-bold text-white transition hover:bg-white hover:text-[#102A36]">
                ← Volver a mi perfil
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-8">

        @if ($compras->isEmpty())

            {{-- Sin compras --}}
            <div class="rounded-xl bg-white px-6 py-14 text-center shadow">
                <p class="text-lg font-bold text-[#102A36]">Aún no tienes compras</p>
                <p class="mt-2 text-sm text-gray-500">Elige una película y reserva tus entradas.</p>
                <a href="{{ route('cartelera') }}"
                   class="mt-6 inline-block rounded-xl bg-[#F28C45] px-6 py-3 font-bold text-[#102A36] transition hover:bg-[#E67832]">
                    Ver cartelera
                </a>
            </div>

        @else

            <div class="overflow-x-auto rounded-xl bg-white p-6 shadow">

                <table class="w-full text-center text-sm">

                    <thead class="bg-[#102A36] text-white">
                        <tr>
                            <th class="p-3">Fecha</th>
                            <th class="p-3">Película</th>
                            <th class="p-3">Entradas</th>
                            <th class="p-3">Confitería</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Comprobante</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($compras as $compra)
                            <tr class="border-b hover:bg-gray-50">

                                <td class="p-3">
                                    {{ \Carbon\Carbon::parse($compra->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td class="p-3 font-semibold">
                                    {{ $peliculas[$compra->id]->titulo ?? '—' }}
                                </td>

                                <td class="p-3">{{ $cantidades[$compra->id] ?? 0 }}</td>

                                <td class="p-3">
                                    S/ {{ number_format($compra->total_confiteria, 2) }}
                                </td>

                                <td class="p-3 font-semibold">
                                    S/ {{ number_format($compra->monto_total, 2) }}
                                </td>

                                <td class="p-3">
                                    <span class="rounded-full px-3 py-1 {{ $compra->estado === 'pagada' ? 'bg-[#0F9BA8] text-white' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($compra->estado) }}
                                    </span>
                                </td>

                                <td class="p-3">
                                    <a href="{{ route('comprobante', $compra->id) }}"
                                       class="rounded bg-[#F28C45] px-3 py-2 text-white transition hover:bg-[#E67832]">
                                        Ver
                                    </a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>

                <div class="mt-6">
                    {{ $compras->links() }}
                </div>

            </div>

        @endif

    </main>

</x-layout-cinetec>