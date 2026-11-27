<x-layout-cinetec>

    <div class="min-h-screen bg-[#F6F4EF]">

        @if($carritoVacio)

        {{-- ====================================== --}}
        {{-- CARRITO VACÍO --}}
        {{-- ====================================== --}}

        <div class="min-h-[75vh] flex items-center justify-center px-4 py-16">

            <div class="w-full max-w-2xl text-center">

                {{-- ICONO DEL CARRITO --}}
                <div class="mx-auto mb-8 flex h-32 w-32 items-center justify-center rounded-full bg-[#102A36] shadow-xl">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-16 w-16 text-[#F28C45]"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.5">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.9a2 2 0 001.9-1.5L22 8H6" />

                        <circle cx="10" cy="20" r="1.5" />
                        <circle cx="18" cy="20" r="1.5" />

                    </svg>

                </div>

                <span class="mb-4 inline-block rounded-full bg-[#F28C45]/15 px-5 py-2 text-sm font-semibold text-[#C66A28]">
                    TU CARRITO DE COMPRAS
                </span>

                <h1 class="mb-4 text-3xl font-extrabold text-[#102A36] sm:text-4xl">
                    ¡Tu carrito está vacío!
                </h1>

                <p class="mx-auto mb-8 max-w-lg text-base leading-7 text-gray-600 sm:text-lg">
                    Todavía no has seleccionado ninguna película ni productos.
                    Descubre nuestra cartelera y encuentra la próxima película
                    que hará especial tu experiencia.
                </p>

                <a href="{{ route('cartelera') }}"
                    class="inline-flex items-center justify-center gap-3 rounded-xl bg-[#F28C45] px-8 py-4 font-bold text-[#102A36] shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-[#e77b32] hover:shadow-xl">

                    Ir a la cartelera

                </a>

                <p class="mt-6 text-sm text-gray-500">
                    ¡Tu próxima aventura comienza aquí!
                </p>

            </div>

        </div>

        @else

        {{-- ====================================== --}}
        {{-- CARRITO CON PRODUCTOS O ENTRADAS --}}
        {{-- ====================================== --}}

        {{-- BANNER --}}
        <section class="bg-[#102A36] px-5 py-8 text-white sm:py-10">

            <div class="mx-auto max-w-6xl">

                <h1 class="text-3xl font-extrabold">
                    Mi carrito
                </h1>

                <p class="mt-2 text-sm text-gray-300">
                    Revisa y administra los productos y entradas de tu compra.
                </p>

            </div>

        </section>


        {{-- CONTENIDO --}}
        <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

                {{-- DETALLE DE LA COMPRA --}}
                <div class="space-y-6 lg:col-span-2">


                    {{-- ENTRADAS DE CINE --}}
                    @if($funcion && count($asientos) > 0)

                    <section class="rounded-2xl bg-white p-6 shadow-md">

                        <div class="mb-5 flex items-center justify-between">

                            <h2 class="text-xl font-extrabold text-[#102A36]">
                                Entradas de cine
                            </h2>

                            <span class="rounded-full bg-[#102A36]/10 px-4 py-2 text-xs font-bold text-[#214653]">
                                {{ count($asientos) }} entrada(s)
                            </span>

                        </div>

                        <h3 class="text-lg font-bold text-[#102A36]">
                            {{ $funcion->pelicula->titulo }}
                        </h3>

                        <div class="mt-4 space-y-2 text-sm text-gray-600">

                            <p>
                                <strong>Fecha:</strong>
                                {{ $funcion->fecha }}
                            </p>

                            <p>
                                <strong>Hora:</strong>
                                {{ $funcion->hora_inicio }}
                            </p>

                            <p>
                                <strong>Sala:</strong>
                                {{ $funcion->sala->nombre ?? 'Sala asignada' }}
                            </p>

                            <p>
                                <strong>Asientos:</strong>
                                {{ implode(', ', $asientos) }}
                            </p>

                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-gray-200 pt-4">

                            <div>
                                <p class="font-semibold text-[#102A36]">
                                    Entradas de cine
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ count($asientos) }} × S/
                                    {{ number_format((float) $funcion->precio_entrada, 2) }}
                                </p>
                            </div>

                            <span class="font-extrabold text-[#102A36]">
                                S/ {{ number_format($totalEntradas, 2) }}
                            </span>

                        </div>

                    </section>

                    @endif


                    {{-- PRODUCTOS DE CONFITERÍA --}}
                    @if($productosConfiteria->isNotEmpty())

                    <section class="rounded-2xl bg-white p-6 shadow-md">

                        <div class="mb-5 flex items-center justify-between">

                            <h2 class="text-xl font-extrabold text-[#102A36]">
                                Productos de confitería
                            </h2>

                            <span class="rounded-full bg-[#F28C45]/15 px-4 py-2 text-xs font-bold text-[#B85F25]">
                                {{ $productosConfiteria->sum('cantidad_seleccionada') }} producto(s)
                            </span>

                        </div>

                        <div class="space-y-5">

                            @foreach($productosConfiteria as $producto)


                            <article class="flex flex-col gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center">

                                {{-- IMAGEN --}}
                                <div class="flex h-24 w-24 flex-shrink-0 items-center justify-center rounded-xl bg-[#F6F4EF] p-2">

                                    @if($producto->imagen)
                                    <img
                                        src="{{ asset($producto->imagen) }}"
                                        alt="{{ $producto->nombre }}"
                                        class="h-full w-full object-contain">
                                    @else
                                    <span class="text-4xl">🍿</span>
                                    @endif

                                </div>

                                {{-- INFORMACIÓN --}}
                                <div class="flex-1">

                                    <h3 class="font-bold text-[#102A36]">
                                        {{ $producto->nombre }}
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $producto->categoria }}
                                    </p>

                                    <p class="mt-2 text-sm text-gray-600">
                                        S/ {{ number_format((float) $producto->precio, 2) }} por unidad
                                    </p>

                                    {{-- CONTROLES DE CANTIDAD --}}
                                    <div class="mt-3 flex items-center gap-3">

                                        {{-- RESTAR --}}
                                        @if($producto->cantidad_seleccionada > 1)
                                        <form action="{{ route('carrito.actualizar', $producto->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="cantidad"
                                                value="{{ $producto->cantidad_seleccionada - 1 }}">

                                            <button
                                                type="submit"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-[#F6F4EF] text-lg font-bold text-[#102A36] hover:bg-gray-200">
                                                −
                                            </button>
                                        </form>
                                        @else
                                        <button
                                            type="button"
                                            disabled
                                            class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-gray-100 bg-gray-100 text-lg text-gray-400">
                                            −
                                        </button>
                                        @endif

                                        {{-- CANTIDAD ACTUAL --}}
                                        <span class="flex h-9 min-w-10 items-center justify-center rounded-lg border border-gray-200 px-3 font-bold text-[#102A36]">
                                            {{ $producto->cantidad_seleccionada }}
                                        </span>

                                        {{-- AUMENTAR --}}
                                        @if($producto->cantidad_seleccionada < $producto->stock)
                                            <form action="{{ route('carrito.actualizar', $producto->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <input
                                                    type="hidden"
                                                    name="cantidad"
                                                    value="{{ $producto->cantidad_seleccionada + 1 }}">

                                                <button
                                                    type="submit"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F28C45] text-lg font-bold text-[#102A36] hover:bg-[#E67832]">
                                                    +
                                                </button>
                                            </form>
                                            @else
                                            <button
                                                type="button"
                                                disabled
                                                class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg bg-gray-200 text-lg text-gray-400">
                                                +
                                            </button>
                                            @endif

                                    </div>

                                    {{-- ELIMINAR PRODUCTO --}}
                                    <form
                                        action="{{ route('carrito.eliminar', $producto->id) }}"
                                        method="POST"
                                        class="mt-3">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            onclick="return confirm('¿Deseas eliminar este producto de tu carrito?')"
                                            class="text-sm font-semibold text-red-500 transition hover:text-red-700">
                                            🗑 Eliminar producto
                                        </button>
                                    </form>
                                </div>
                                {{-- SUBTOTAL --}}
                                <div class="text-left sm:text-right">

                                    <p class="text-lg font-extrabold text-[#102A36]">
                                        S/ {{ number_format($producto->subtotal, 2) }}
                                    </p>

                                </div>

                            </article>
                            @endforeach

                        </div>

                    </section>

                    @endif

                </div>


                {{-- RESUMEN DEL PAGO --}}
                <aside class="rounded-2xl bg-white p-6 shadow-md">

                    <h2 class="mb-6 text-xl font-extrabold text-[#102A36]">
                        Detalle del pago
                    </h2>

                    <div class="space-y-4">

                        <div class="flex items-center justify-between text-sm text-gray-600">

                            <span>
                                Entradas ({{ count($asientos) }})
                            </span>

                            <span class="font-semibold text-[#102A36]">
                                S/ {{ number_format($totalEntradas, 2) }}
                            </span>

                        </div>

                        <div class="flex items-center justify-between text-sm text-gray-600">

                            <span>Confitería</span>

                            <span class="font-semibold text-[#102A36]">
                                S/ {{ number_format($totalConfiteria, 2) }}
                            </span>

                        </div>

                        <div class="border-t border-gray-200 pt-4">

                            <div class="flex items-center justify-between">

                                <span class="font-bold text-[#102A36]">
                                    Total
                                </span>

                                <span class="text-2xl font-extrabold text-[#102A36]">
                                    S/ {{ number_format($total, 2) }}
                                </span>

                            </div>

                        </div>

                    </div>



                    {{-- 1. CONTINUAR AL PAGO --}}
                    <form
                        method="GET"
                        action="{{ $funcion && count($asientos) > 0
                            ? route('pago')
                            : route('pago.confiteria') }}"
                        class="mt-7">

                        @if($funcion && count($asientos) > 0)

                        {{-- ID DE LA FUNCIÓN --}}
                        <input
                            type="hidden"
                            name="funcion_id"
                            value="{{ $funcion->id }}">

                        {{-- ASIENTOS SELECCIONADOS --}}
                        @foreach ($asientos as $asiento)
                        <input
                            type="hidden"
                            name="asientos[]"
                            value="{{ $asiento }}">
                        @endforeach

                        @endif

                        <button
                            type="submit"
                            class="w-full cursor-pointer rounded-xl bg-[#F28C45] px-4 py-3 font-bold text-[#102A36] shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-[#E67832] hover:shadow-md">
                            Continuar compra
                        </button>

                    </form>


                    {{-- 2. SEGUIR VIENDO PELÍCULAS --}}
                    <a
                        href="{{ route('cartelera') }}"
                        class="mt-3 block w-full rounded-xl border-2 border-[#102A36] px-4 py-3 text-center font-bold text-[#102A36] transition duration-300 hover:bg-[#102A36] hover:text-white">
                        Seguir viendo películas
                    </a>

                    {{-- 3. CANCELAR COMPRA --}}
                    <form
                        method="POST"
                        action="{{ route('carrito.cancelar') }}"
                        class="mt-3"
                        onsubmit="return confirm('¿Estás seguro de que deseas cancelar y vaciar tu compra?');">

                        @csrf

                        <button
                            type="submit"
                            class="w-full cursor-pointer rounded-xl border border-gray-300 bg-[#F6F4EF] px-4 py-3 font-semibold text-gray-600 transition duration-300 hover:border-gray-400 hover:bg-gray-200 hover:text-[#102A36]">
                            Eliminar / cancelar compra
                        </button>

                    </form>

                    <p class="mt-4 text-center text-xs text-gray-400">
                        Revisa tus productos y entradas antes de continuar con el pago.
                    </p>

                </aside>

            </div>

        </main>

        @endif

    </div>

</x-layout-cinetec>