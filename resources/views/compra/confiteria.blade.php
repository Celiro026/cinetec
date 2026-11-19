
<x-layout-cinetec>

    {{-- CONTENEDOR PRINCIPAL --}}
    <div
        id="confiteriaApp"
        data-total-entradas="{{ count($asientos) * (float) $funcion->precio_entrada }}"
        class="min-h-screen bg-[#F6F4EF]"
    >

        {{-- 1. ENCABEZADO --}}
        <section class="bg-[#102A36] px-5 py-8 text-white">
            <div class="mx-auto max-w-6xl">

                <span class="text-sm font-semibold text-[#F28C45]">
                    TU EXPERIENCIA CINETEC
                </span>

                <h1 class="mt-2 text-3xl font-extrabold">
                    ¡Completa tu experiencia!
                </h1>

                <p class="mt-2 text-sm text-gray-300">
                    Elige tus productos favoritos para disfrutar tu película.
                </p>

            </div>
        </section>


        {{-- 2. INDICADOR DE PROGRESO --}}
        <div class="mx-auto max-w-6xl px-4 pt-7 sm:px-6">

            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold sm:gap-3 sm:text-sm">

                <span class="rounded-full bg-white px-4 py-2 text-[#214653] shadow-sm">
                    1. Película y función
                </span>

                <span class="rounded-full bg-white px-4 py-2 text-[#214653] shadow-sm">
                    2. Asientos
                </span>

                <span class="rounded-full bg-[#102A36] px-4 py-2 text-white shadow-sm">
                    3. Confitería
                </span>

                <span class="rounded-full bg-white px-4 py-2 text-[#214653] shadow-sm">
                    4. Carrito
                </span>

                <span class="rounded-full bg-white px-4 py-2 text-[#214653] shadow-sm">
                    5. Pago
                </span>

            </div>

        </div>


        {{-- 3. CONTENIDO PRINCIPAL --}}
        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">

            {{-- MENSAJES DE VALIDACIÓN --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                    <p class="mb-2 font-bold">
                        No se pudo procesar tu selección:
                    </p>

                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif


            <div class="grid items-start gap-6 lg:grid-cols-3">


                {{-- 4. PRODUCTOS DE CONFITERÍA --}}
                <section class="lg:col-span-2">

                    <div class="mb-5">

                        <h2 class="text-2xl font-extrabold text-[#102A36]">
                            Nuestra confitería
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Selecciona tus productos y ajusta las cantidades.
                        </p>

                    </div>


                    {{-- FORMULARIO PARA GUARDAR PRODUCTOS --}}
                    <form
                        id="formConfiteria"
                        method="POST"
                        action="{{ route('compra.confiteria.guardar') }}"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="funcion_id"
                            value="{{ $funcion->id }}"
                        >

                        {{-- ASIENTOS SELECCIONADOS --}}
                        @foreach ($asientos as $asiento)

                            <input
                                type="hidden"
                                name="asientos[]"
                                value="{{ $asiento }}"
                            >

                        @endforeach


                        @if ($productos->isNotEmpty())

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                @foreach ($productos as $producto)

                                    @php
                                        $cantidadInicial = (int) (
                                            old('productos.' . $producto->id)
                                            ?? ($cantidades[$producto->id] ?? 0)
                                        );

                                        $cantidadInicial = min(
                                            max(0, $cantidadInicial),
                                            (int) $producto->stock
                                        );
                                    @endphp

                                    <article
                                        class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                                        data-producto
                                        data-precio="{{ $producto->precio }}"
                                        data-nombre="{{ $producto->nombre }}"
                                    >

                                        {{-- IMAGEN --}}
                                        <div class="flex h-48 items-center justify-center bg-white p-4">

                                            @if ($producto->imagen)

                                                <img
                                                    src="{{ asset('storage/' . $producto->imagen) }}"
                                                    alt="{{ $producto->nombre }}"
                                                    class="h-full w-full object-contain"
                                                    loading="lazy"
                                                >

                                            @else

                                                <span class="text-6xl">
                                                    🍿
                                                </span>

                                            @endif

                                        </div>


                                        {{-- INFORMACIÓN DEL PRODUCTO --}}
                                        <div class="p-5">

                                            <span class="text-xs font-semibold text-[#214653]">
                                                {{ $producto->categoria }}
                                            </span>

                                            <h3 class="mt-2 text-lg font-bold text-[#102A36]">
                                                {{ $producto->nombre }}
                                            </h3>

                                            <p class="mt-2 text-xl font-extrabold text-[#F28C45]">
                                                S/ {{ number_format((float) $producto->precio, 2) }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $producto->stock }} unidades disponibles
                                            </p>


                                            {{-- SELECTOR DE CANTIDAD --}}
                                            <div class="mt-5 border-b border-gray-200 pb-4">

                                                <div class="flex items-center justify-between gap-2">

                                                    <span class="text-sm font-semibold text-[#214653]">
                                                        Cantidad
                                                    </span>

                                                    <div class="flex items-center gap-3">

                                                        <button
                                                            type="button"
                                                            data-restar
                                                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-300 font-bold text-[#214653] transition hover:bg-gray-100"
                                                            aria-label="Disminuir cantidad"
                                                        >
                                                            −
                                                        </button>

                                                        <input
                                                            type="number"
                                                            name="productos[{{ $producto->id }}]"
                                                            value="{{ $cantidadInicial }}"
                                                            min="0"
                                                            max="{{ $producto->stock }}"
                                                            data-cantidad
                                                            class="w-10 border-0 bg-transparent p-0 text-center font-bold text-[#102A36] focus:ring-0"
                                                        >

                                                        <button
                                                            type="button"
                                                            data-sumar
                                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F28C45] font-bold text-[#102A36] transition hover:bg-[#E67832]"
                                                            aria-label="Aumentar cantidad"
                                                        >
                                                            +
                                                        </button>

                                                    </div>

                                                </div>

                                            </div>


                                            {{-- SUBTOTAL DEL PRODUCTO --}}
                                            <div class="flex items-center justify-between pt-4">

                                                <span class="text-sm text-gray-600">
                                                    Subtotal
                                                </span>

                                                <span
                                                    data-subtotal
                                                    class="font-bold text-[#102A36]"
                                                >
                                                    S/ {{ number_format((float) $producto->precio * $cantidadInicial, 2) }}
                                                </span>

                                            </div>

                                        </div>

                                    </article>

                                @endforeach

                            </div>

                        @else

                            {{-- SIN PRODUCTOS DISPONIBLES --}}
                            <div class="rounded-2xl bg-white p-10 text-center shadow-sm">

                                <div class="mb-3 text-5xl">
                                    🍿
                                </div>

                                <h3 class="text-xl font-bold text-[#102A36]">
                                    No hay productos disponibles
                                </h3>

                                <p class="mt-2 text-sm text-gray-500">
                                    Por el momento no tenemos productos de confitería disponibles.
                                    Puedes continuar solamente con tus entradas.
                                </p>

                            </div>

                        @endif

                    </form>

                </section>



                {{-- 5. RESUMEN LATERAL --}}
                <aside class="overflow-hidden rounded-2xl bg-white shadow-md lg:sticky lg:top-6">

                    <div class="bg-[#102A36] px-5 py-4 text-white">

                        <h2 class="text-lg font-bold">
                            Resumen de compra
                        </h2>

                        <p class="mt-1 text-xs text-gray-300">
                            Revisa los detalles de tu pedido.
                        </p>

                    </div>


                    <div class="space-y-4 p-5">


                        {{-- PELÍCULA --}}
                        <div>

                            <p class="text-xs text-gray-500">
                                Película
                            </p>

                            <p class="mt-1 font-bold text-[#102A36]">
                                {{ $funcion->pelicula->titulo }}
                            </p>

                        </div>


                        {{-- FECHA Y HORA --}}
                        <div class="grid grid-cols-2 gap-3">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Fecha
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#214653]">
                                    {{ $funcion->fecha }}
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Hora
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#214653]">
                                    {{ $funcion->hora_inicio }}
                                </p>

                            </div>

                        </div>


                        {{-- SALA --}}
                        <div>

                            <p class="text-xs text-gray-500">
                                Sala
                            </p>

                            <p class="mt-1 text-sm font-semibold text-[#214653]">
                                {{ $funcion->sala->nombre_sala }}
                            </p>

                        </div>


                        {{-- ASIENTOS --}}
                        <div>

                            <p class="text-xs text-gray-500">
                                Asientos seleccionados
                            </p>

                            <div class="mt-2 flex flex-wrap gap-2">

                                @foreach ($asientos as $asiento)

                                    <span class="rounded-md bg-[#102A36]/10 px-3 py-1 text-xs font-bold text-[#102A36]">
                                        {{ $asiento }}
                                    </span>

                                @endforeach

                            </div>

                        </div>


                        {{-- DETALLE DE IMPORTES --}}
                        <div class="border-t border-gray-200 pt-4">

                            {{-- ENTRADAS --}}
                            <div class="mb-4 flex justify-between text-sm">

                                <span class="text-gray-600">
                                    Entradas ({{ count($asientos) }})
                                </span>

                                <span class="font-semibold text-[#102A36]">
                                    S/ {{ number_format(count($asientos) * (float) $funcion->precio_entrada, 2) }}
                                </span>

                            </div>


                            {{-- CONFITERÍA --}}
                            <div class="mb-3">

                                <p class="mb-3 text-sm font-semibold text-[#102A36]">
                                    Confitería
                                </p>

                                {{-- AQUÍ SE MOSTRARÁ CADA PRODUCTO --}}
                                <div
                                    id="productosSeleccionados"
                                    class="space-y-3"
                                >

                                    <p class="text-xs text-gray-400">
                                        No has agregado productos.
                                    </p>

                                </div>

                            </div>


                            {{-- TOTAL GENERAL --}}
                            <div class="flex justify-between border-t border-gray-200 pt-4">

                                <span class="font-bold text-[#102A36]">
                                    Total estimado
                                </span>

                                <span
                                    id="totalGeneral"
                                    class="text-xl font-extrabold text-[#102A36]"
                                >
                                    S/ {{ number_format(count($asientos) * (float) $funcion->precio_entrada, 2) }}
                                </span>

                            </div>

                        </div>


                        {{-- CONTINUAR AL CARRITO --}}
                        <button
                            type="submit"
                            form="formConfiteria"
                            class="w-full rounded-xl bg-[#F28C45] px-4 py-3 font-bold text-[#102A36] shadow-sm transition hover:bg-[#E67832]"
                        >
                            Continuar al carrito →
                        </button>


                        {{-- OMITIR CONFITERÍA --}}
                        <form
                            method="POST"
                            action="{{ route('compra.confiteria.omitir') }}"
                        >

                            @csrf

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
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-[#214653] transition hover:bg-gray-50"
                            >
                                Omitir confitería
                            </button>

                        </form>


                        <p class="text-center text-xs text-gray-400">
                            La compra de confitería es opcional.
                        </p>

                    </div>

                </aside>

            </div>

        </main>

    </div>



    {{-- 6. JAVASCRIPT: CANTIDADES Y RESUMEN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const contenedor = document.getElementById('confiteriaApp');

            if (!contenedor) {
                return;
            }

            const productos = contenedor.querySelectorAll('[data-producto]');

            const totalGeneral = document.getElementById('totalGeneral');

            const contenedorProductos = document.getElementById('productosSeleccionados');

            const totalEntradas = Number(contenedor.dataset.totalEntradas) || 0;


            // ACTUALIZAR EL RESUMEN DE COMPRA
            function actualizarResumen() {

                let totalConfiteria = 0;

                const seleccionados = [];


                // RECORRER TODOS LOS PRODUCTOS
                productos.forEach(function(producto) {

                    const precio = Number(producto.dataset.precio) || 0;

                    const nombre = producto.dataset.nombre || '';

                    const input = producto.querySelector('[data-cantidad]');

                    const subtotal = producto.querySelector('[data-subtotal]');

                    const maximo = Number(input.max) || 0;

                    let cantidad = parseInt(input.value, 10) || 0;


                    // VALIDAR CANTIDAD
                    cantidad = Math.max(0, Math.min(cantidad, maximo));

                    input.value = cantidad;


                    // CALCULAR SUBTOTAL
                    const importe = precio * cantidad;

                    subtotal.textContent = 'S/ ' + importe.toFixed(2);

                    totalConfiteria += importe;


                    // GUARDAR PRODUCTOS SELECCIONADOS
                    if (cantidad > 0) {

                        seleccionados.push({
                            nombre: nombre,
                            cantidad: cantidad,
                            subtotal: importe
                        });

                    }

                });


                // LIMPIAR EL CONTENEDOR ANTERIOR
                contenedorProductos.replaceChildren();


                // MOSTRAR MENSAJE SI NO HAY PRODUCTOS
                if (seleccionados.length === 0) {

                    const mensaje = document.createElement('p');

                    mensaje.className = 'text-xs text-gray-400';

                    mensaje.textContent = 'No has agregado productos.';

                    contenedorProductos.appendChild(mensaje);

                } else {

                    // MOSTRAR CADA PRODUCTO
                    seleccionados.forEach(function(producto) {

                        const fila = document.createElement('div');

                        fila.className = 'flex justify-between gap-3 text-sm';


                        // NOMBRE Y CANTIDAD
                        const informacion = document.createElement('div');

                        const nombre = document.createElement('p');

                        nombre.className = 'font-semibold text-[#102A36]';

                        nombre.textContent = producto.nombre;


                        const detalle = document.createElement('p');

                        detalle.className = 'text-xs text-gray-500';

                        detalle.textContent =
                            producto.cantidad +
                            (producto.cantidad === 1 ? ' unidad' : ' unidades');


                        informacion.appendChild(nombre);

                        informacion.appendChild(detalle);


                        // IMPORTE DEL PRODUCTO
                        const importe = document.createElement('span');

                        importe.className = 'whitespace-nowrap font-semibold text-[#102A36]';

                        importe.textContent = 'S/ ' + producto.subtotal.toFixed(2);


                        fila.appendChild(informacion);

                        fila.appendChild(importe);

                        contenedorProductos.appendChild(fila);

                    });

                }


                // ACTUALIZAR TOTAL GENERAL
                totalGeneral.textContent =
                    'S/ ' + (totalEntradas + totalConfiteria).toFixed(2);

            }


            // CONFIGURAR BOTONES DE CANTIDAD
            productos.forEach(function(producto) {

                const input = producto.querySelector('[data-cantidad]');

                const sumar = producto.querySelector('[data-sumar]');

                const restar = producto.querySelector('[data-restar]');


                // AUMENTAR CANTIDAD
                sumar.addEventListener('click', function() {

                    const cantidad = parseInt(input.value, 10) || 0;

                    const maximo = Number(input.max) || 0;

                    if (cantidad < maximo) {
                        input.value = cantidad + 1;
                    }

                    actualizarResumen();

                });


                // DISMINUIR CANTIDAD
                restar.addEventListener('click', function() {

                    const cantidad = parseInt(input.value, 10) || 0;

                    if (cantidad > 0) {
                        input.value = cantidad - 1;
                    }

                    actualizarResumen();

                });


                // INGRESO MANUAL DE CANTIDAD
                input.addEventListener('input', actualizarResumen);

                input.addEventListener('change', actualizarResumen);

            });


            // ACTUALIZAR AL CARGAR LA PÁGINA
            actualizarResumen();

        });
    </script>

</x-layout-cinetec>
