
<x-layout-cinetec>

    {{-- ENCABEZADO DEL CARRITO --}}
    <header class="bg-[#102A36] px-6 py-7 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">
                Mi carrito
            </h1>
            <p class="mt-1 text-sm text-gray-300">
                Revisa los detalles de tu compra antes de continuar.
            </p>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">

        {{-- INDICADOR DE PROGRESO: 5 ETAPAS DE COMPRA --}}
        <div class="mb-6 flex flex-wrap gap-3 text-sm font-semibold">

            {{-- Paso 1: Película y función --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                1. Película y función
            </span>

            {{-- Paso 2: Asientos --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                2. Asientos
            </span>

            {{-- Paso 3: Confitería --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                3. Confitería
            </span>

            {{-- Paso 4: Carrito (ACTIVO) --}}
            <span class="rounded-full bg-[#102A36] px-4 py-2 text-white shadow-sm">
                4. Carrito
            </span>

            {{-- Paso 5: Pago --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                5. Pago
            </span>

        </div>


        {{-- MENSAJE DE CONFIRMACIÓN --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-3">

            {{-- DETALLE DE LA COMPRA --}}
            <section class="space-y-6 lg:col-span-2">

                {{-- PELÍCULA Y ENTRADAS --}}
                <div class="rounded-2xl bg-white p-6 shadow-md">

                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="text-xl font-bold text-[#102A36]">
                            Resumen de compra
                        </h2>

                        <span class="rounded-full bg-[#102A36]/10 px-3 py-1 text-xs font-semibold text-[#102A36]">
                            Entradas
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-[#102A36]">
                        {{ $funcion->pelicula->titulo }}
                    </h3>

                    <div class="mt-4 space-y-2 text-sm text-gray-600">

                        <p>
                            <span class="font-semibold text-[#214653]">Fecha:</span>
                            {{ $funcion->fecha }}
                        </p>

                        <p>
                            <span class="font-semibold text-[#214653]">Hora:</span>
                            {{ $funcion->hora_inicio }}
                        </p>

                        <p>
                            <span class="font-semibold text-[#214653]">Sala:</span>
                            {{ $funcion->sala->nombre_sala }}
                        </p>

                        <p>
                            <span class="font-semibold text-[#214653]">Asientos:</span>
                            {{ implode(', ', $asientos) }}
                        </p>

                        <p>
                            <span class="font-semibold text-[#214653]">Cantidad:</span>
                            {{ $cantidad }} entrada(s)
                        </p>

                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-gray-200 pt-4">

                        <div>
                            <p class="font-semibold text-[#102A36]">
                                Entradas de cine
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $cantidad }} × S/
                                {{ number_format((float) $funcion->precio_entrada, 2) }}
                            </p>
                        </div>

                        <p class="font-bold text-[#102A36]">
                            S/ {{ number_format($totalEntradas, 2) }}
                        </p>

                    </div>

                </div>

                {{-- PRODUCTOS DE CONFITERÍA --}}
                <div class="rounded-2xl bg-white p-6 shadow-md">

                    <div class="mb-5 flex items-center justify-between">

                        <h2 class="text-xl font-bold text-[#102A36]">
                            Productos de confitería
                        </h2>

                        <span class="rounded-full bg-[#F28C45]/15 px-3 py-1 text-xs font-semibold text-[#C66A28]">
                            Confitería
                        </span>

                    </div>

                    @forelse ($productosConfiteria as $producto)

                        <div class="flex flex-col gap-4 border-b border-gray-100 py-4 last:border-b-0 sm:flex-row sm:items-center">

                            {{-- IMAGEN DEL PRODUCTO --}}
                            <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#F6F4EF] p-2">

                                @if ($producto->imagen)

                                    <img
                                        src="{{ asset($producto->imagen) }}"
                                        alt="{{ $producto->nombre }}"
                                        class="h-full w-full object-contain"
                                    >

                                @else

                                    <span class="text-3xl">🍿</span>

                                @endif

                            </div>

                            {{-- INFORMACIÓN DEL PRODUCTO --}}
                            <div class="flex-1">

                                <h3 class="font-bold text-[#102A36]">
                                    {{ $producto->nombre }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $producto->categoria }}
                                </p>

                                <p class="mt-1 text-sm text-gray-600">
                                    Cantidad:
                                    {{ $producto->cantidad_seleccionada }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Precio unitario:
                                    S/ {{ number_format((float) $producto->precio, 2) }}
                                </p>

                            </div>

                            {{-- SUBTOTAL DEL PRODUCTO --}}
                            <div class="sm:text-right">

                                <p class="text-xs text-gray-500">
                                    Subtotal
                                </p>

                                <p class="text-lg font-bold text-[#102A36]">
                                    S/ {{ number_format($producto->subtotal, 2) }}
                                </p>

                            </div>

                        </div>

                    @empty

                        <div class="rounded-xl bg-[#F6F4EF] px-5 py-8 text-center">

                            <div class="mb-3 text-4xl">
                                🍿
                            </div>

                            <h3 class="font-semibold text-[#102A36]">
                                No agregaste productos de confitería
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                Puedes continuar solamente con tus entradas.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>

            {{-- DETALLE DEL PAGO --}}
            <aside class="rounded-2xl bg-white p-6 shadow-md lg:sticky lg:top-6">

                <h2 class="mb-6 text-xl font-bold text-[#102A36]">
                    Detalle del pago
                </h2>

                <div class="space-y-4">

                    {{-- TOTAL DE ENTRADAS --}}
                    <div class="flex justify-between gap-3 text-sm">

                        <span class="text-gray-600">
                            Entradas ({{ $cantidad }})
                        </span>

                        <span class="font-semibold text-[#102A36]">
                            S/ {{ number_format($totalEntradas, 2) }}
                        </span>

                    </div>

                    {{-- TOTAL DE CONFITERÍA --}}
                    <div class="flex justify-between gap-3 text-sm">

                        <span class="text-gray-600">
                            Confitería
                        </span>

                        <span class="font-semibold text-[#102A36]">
                            S/ {{ number_format($totalConfiteria, 2) }}
                        </span>

                    </div>

                    {{-- TOTAL GENERAL --}}
                    <div class="border-t border-gray-200 pt-4">

                        <div class="flex items-center justify-between gap-3">

                            <span class="text-lg font-bold text-[#102A36]">
                                Total
                            </span>

                            <span class="text-2xl font-extrabold text-[#102A36]">
                                S/ {{ number_format($total, 2) }}
                            </span>

                        </div>

                    </div>

                </div>

                {{-- CONTINUAR AL PAGO --}}
                <form
                    method="GET"
                    action="{{ route('pago') }}"
                    class="mt-7"
                >

                    <input
                        type="hidden"
                        name="funcion_id"
                        value="{{ $funcion->id }}"
                    >

                    @foreach ($asientos as $asiento)

                        <input
                            type="hidden"
                            name="asientos[]"
                            value="{{ $asiento }}"
                        >

                    @endforeach

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#F28C45] px-4 py-3 font-bold text-[#102A36] shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-[#E67832] hover:shadow-md"
                    >
                        Continuar compra
                    </button>

                </form>

                {{-- SEGUIR VIENDO PELÍCULAS --}}
                <a
                    href="{{ route('cartelera') }}"
                    class="mt-3 block w-full rounded-xl border-2 border-[#102A36] px-4 py-3 text-center font-bold text-[#102A36] transition duration-300 hover:bg-[#102A36] hover:text-white"
                >
                    Seguir viendo películas
                </a>

                {{-- CANCELAR COMPRA --}}
                <form
                    method="POST"
                    action="{{ route('carrito.cancelar') }}"
                    class="mt-3"
                    onsubmit="return confirm('¿Estás seguro de que deseas cancelar y vaciar tu compra?');"
                >

                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-xl border border-red-300 px-4 py-3 font-semibold text-red-600 transition duration-300 hover:bg-red-50"
                    >
                        Eliminar / cancelar compra
                    </button>

                </form>

                <p class="mt-5 text-center text-xs text-gray-400">
                    Revisa tus datos antes de continuar con el pago.
                </p>

            </aside>

        </div>

    </main>

</x-layout-cinetec>
