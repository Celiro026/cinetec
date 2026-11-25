<x-layout-cinetec>

    {{-- ENCABEZADO --}}
{{-- Encabezado azul petróleo de CineTec --}}
    <header class="bg-[#102A36] px-6 py-6 text-white">

        <div class="mx-auto max-w-6xl">
            <p class="mb-1 text-sm font-semibold uppercase tracking-widest text-white/80">
                CINETEC · CHECKOUT
            </p>
            <h1 class="text-3xl font-bold">Finalizar compra</h1>
            <p class="mt-1 text-sm text-white/90">
                Estás a un paso de disfrutar tu película favorita.
            </p>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">


        {{-- INDICADOR DE PROGRESO: 5 ETAPAS --}}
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

            {{-- Paso 4: Carrito --}}
            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                4. Carrito
            </span>

            {{-- Paso 5: Pago (ACTIVO) --}}
            <span class="rounded-full bg-[#102A36] px-4 py-2 text-white shadow-sm">
                5. Pago
            </span>

            <span class="rounded-full bg-[#102A36] px-4 py-2 font-bold text-white shadow">
                5. Pago
            </span>
        </div>


        {{-- DATOS DEL COMPRADOR AUTENTICADO --}}
        {{-- Los datos se obtienen de la sesión. --}}
        {{-- El navegador no puede seleccionar el user_id. --}}
        <section class="mb-6 rounded-lg bg-white p-6 shadow-md">

            <h2 class="mb-4 text-xl font-bold text-petroleo">
                Datos del comprador
            </h2>

            <p class="mb-2">
                <strong>Nombre:</strong>
                {{ $cliente->name }}
            </p>

            <p>
                <strong>Correo:</strong>
                {{ $cliente->email }}
            </p>

        </section>

        {{-- ERRORES DE VALIDACIÓN --}}
        @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="mb-2 font-bold">No se pudo completar la operación:</p>
            @foreach ($errors->all() as $error)
            <p class="text-sm">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        {{-- DATOS DEL CLIENTE --}}
        <section class="mb-6 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-orange-100 text-xl">
                    👤
                </div>
                <div>
                    <h2 class="font-bold text-petroleo">Datos del comprador</h2>
                    <p class="text-sm text-gray-500">
                        {{ $cliente->name }} · {{ $cliente->email }}
                    </p>
                </div>
            </div>
        </section>

        {{-- FORMULARIO --}}
        <form method="POST"
            action="{{ route('confirmar') }}"
            id="formularioPago">

            @csrf

            <input type="hidden" name="funcion_id" value="{{ $funcion->id }}">

            @foreach ($asientos as $asiento)
            <input type="hidden" name="asientos[]" value="{{ $asiento }}">
            @endforeach

            <div class="grid gap-6 lg:grid-cols-5">

                {{-- COLUMNA DE PAGO --}}
                <section class="space-y-5 lg:col-span-3">

                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                        <div class="mb-6">
                            <h2 class="text-xl font-bold text-petroleo">
                                Método de pago
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Selecciona cómo deseas realizar tu pago de demostración.
                            </p>
                        </div>

                        {{-- OPCIONES --}}
                        <div class="grid gap-3 sm:grid-cols-3">

                            <label class="cursor-pointer">
                                <input type="radio"
                                    name="metodo_pago"
                                    value="yape"
                                    class="peer sr-only"
                                    @checked(old('metodo_pago', 'yape' )==='yape' )>

                                <div class="rounded-xl border-2 border-gray-200 p-4 transition peer-checked:border-orange-500 peer-checked:bg-orange-50">
                                    <span class="text-2xl">📱</span>
                                    <p class="mt-2 font-bold text-gray-800">Yape</p>
                                    <p class="text-xs text-gray-500">Pago móvil</p>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio"
                                    name="metodo_pago"
                                    value="plin"
                                    class="peer sr-only"
                                    @checked(old('metodo_pago')==='plin' )>

                                <div class="rounded-xl border-2 border-gray-200 p-4 transition peer-checked:border-[#F28C45] peer-checked:bg-orange-50">
                                    <span class="text-2xl">💳</span>
                                    <p class="mt-2 font-bold text-gray-800">Plin</p>
                                    <p class="text-xs text-gray-500">Pago móvil</p>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio"
                                    name="metodo_pago"
                                    value="tarjeta"
                                    class="peer sr-only"
                                    @checked(old('metodo_pago')==='tarjeta' )>

                                <div class="rounded-xl border-2 border-gray-200 p-4 transition peer-checked:border-[#F28C45] peer-checked:bg-orange-50">
                                    <span class="text-2xl">💳</span>
                                    <p class="mt-2 font-bold text-gray-800">Tarjeta</p>
                                    <p class="text-xs text-gray-500">Débito o crédito</p>
                                </div>
                            </label>

                        </div>

                        {{-- PANEL YAPE --}}
                        <div id="panelYape" class="payment-panel mt-6 rounded-xl border border-orange-200 bg-orange-50 p-5">

                            <div class="text-center">
                                <h3 class="text-lg font-bold text-gray-800">
                                    Pago con Yape
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    Escanea el código ilustrativo de demostración.
                                </p>

                                <div class="mx-auto my-5 flex h-36 w-36 items-center justify-center rounded-xl border-4 border-white bg-white shadow">
                                    <span class="text-7xl">
                                        <img
                                            src="{{ route('codigo-qr.generar', ['referencia' => $referenciaYape]) }}"
                                            alt="QR de demostración de Yape"
                                            class="mx-auto h-36 w-36 rounded-lg bg-white p-2" />
                                    </span>
                                </div>

                                <p class="font-bold text-orange-600">
                                    S/ {{ number_format($total, 2) }}
                                </p>

                                <div class="mt-5 space-y-4 text-left">

                                    <div>
                                        <label for="numeroOperacionYape"
                                            class="mb-1 block text-sm font-semibold text-gray-700">
                                            Número de operación
                                        </label>

                                        <input
                                            type="text"
                                            id="numeroOperacionYape"
                                            name="numero_operacion"
                                            inputmode="numeric"
                                            maxlength="8"
                                            placeholder="Ingresa 8 dígitos"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                                    </div>

                                    <div>
                                        <label for="codigoSeguridadYape"
                                            class="mb-1 block text-sm font-semibold text-gray-700">
                                            Código de seguridad
                                        </label>

                                        <input
                                            type="password"
                                            id="codigoSeguridadYape"
                                            name="codigo_seguridad"
                                            inputmode="numeric"
                                            maxlength="3"
                                            placeholder="Ingresa 3 dígitos"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                                    </div>

                                    <p class="text-xs text-gray-500">
                                        Ingresa tus datos para completar el pago.
                                    </p>

                                </div>

                            </div>
                        </div>

                        {{-- PANEL PLIN --}}
                        <div id="panelPlin" class="payment-panel mt-6 hidden rounded-xl border border-cyan-200 bg-cyan-50 p-5">

                            <div class="text-center">
                                <h3 class="text-lg font-bold text-gray-800">
                                    Pago con Plin
                                </h3>
                                <p class="mt-2 text-sm text-gray-600">
                                    Pago mediante billetera digital.
                                </p>

                                <div class="mx-auto my-5 flex h-28 w-28 items-center justify-center rounded-full bg-white shadow">
                                    <span class="text-6xl">
                                        <img
                                            src="{{ route('codigo-qr.generar', ['referencia' => $referenciaPlin]) }}"
                                            alt="QR de demostración de Plin"
                                            class="mx-auto h-36 w-36 rounded-lg bg-white p-2" />
                                    </span>
                                </div>

                                <p class="font-bold text-cyan-700">
                                    Importe: S/ {{ number_format($total, 2) }}
                                </p>

                                <div class="mt-5 space-y-4 text-left">

                                    <div>
                                        <label for="numeroOperacionPlin"
                                            class="mb-1 block text-sm font-semibold text-gray-700">
                                            Número de operación
                                        </label>

                                        <input
                                            type="text"
                                            id="numeroOperacionPlin"
                                            name="numero_operacion"
                                            inputmode="numeric"
                                            maxlength="8"
                                            placeholder="Ingresa entre 6 y 8 dígitos"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">
                                    </div>

                                    <p class="text-xs text-gray-500">
                                        Ingresa un número de 6 u 8 dígitos para completar el pago.
                                    </p>

                                </div>
                            </div>
                        </div>

                        {{-- PANEL TARJETA --}}
                        <div id="panelTarjeta" class="payment-panel mt-6 hidden">

                            <h3 class="mb-4 text-lg font-bold text-petroleo">
                                Datos de la tarjeta
                            </h3>

                            {{-- VISTA PREVIA --}}
                            <div class="mb-6 overflow-hidden rounded-2xl bg-gradient-to-br from-[#102A36] to-[#245568] p-6 text-white shadow-lg">

                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold tracking-widest">
                                        CINETEC
                                    </span>
                                    <span class="text-2xl">▰</span>
                                </div>

                                <p id="previewNumero" class="my-7 text-xl tracking-widest">
                                    •••• •••• •••• ••••
                                </p>

                                <div class="flex justify-between">
                                    <div>
                                        <p class="text-xs text-white/60">TITULAR</p>
                                        <p id="previewTitular" class="text-sm font-semibold uppercase">
                                            NOMBRE DEL TITULAR
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-white/60">VENCIMIENTO</p>
                                        <p id="previewFecha" class="text-sm font-semibold">
                                            MM/AA
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- CAMPOS FICTICIOS --}}
                            <div class="space-y-4">

                                <div>
                                    <label for="titular" class="mb-1 block text-sm font-semibold text-gray-700">
                                        Nombre del titular
                                    </label>
                                    <input id="titular"
                                        type="text"
                                        maxlength="60"
                                        autocomplete="off"
                                        placeholder="Ej. JUAN PEREZ"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                                </div>

                                <div>
                                    <label for="numeroTarjeta" class="mb-1 block text-sm font-semibold text-gray-700">
                                        Número de tarjeta
                                    </label>
                                    <input id="numeroTarjeta"
                                        type="text"
                                        inputmode="numeric"
                                        maxlength="19"
                                        autocomplete="off"
                                        placeholder="0000 0000 0000 0000"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="vencimiento" class="mb-1 block text-sm font-semibold text-gray-700">
                                            Vencimiento
                                        </label>
                                        <input id="vencimiento"
                                            type="text"
                                            maxlength="5"
                                            autocomplete="off"
                                            placeholder="MM/AA"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                                    </div>

                                    <div>
                                        <label for="cvv" class="mb-1 block text-sm font-semibold text-gray-700">
                                            CVV
                                        </label>
                                        <input id="cvv"
                                            type="password"
                                            inputmode="numeric"
                                            maxlength="4"
                                            autocomplete="off"
                                            placeholder="•••"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                                    </div>
                                </div>

                                <p class="rounded-lg bg-yellow-50 p-3 text-xs text-yellow-800">
                                    ⚠️ Formulario exclusivamente académico. Utiliza datos inventados.
                                </p>

                            </div>
                        </div>

                    </div>

                    
                </section>

                {{-- RESUMEN DE COMPRA --}}
                <aside class="lg:col-span-2">
                    <div class="sticky top-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                        <h2 class="mb-5 text-xl font-bold text-petroleo">
                            Resumen de compra
                        </h2>

                        <div class="rounded-xl bg-[#102A36] p-4 text-white">
                            <p class="text-xs text-white/70">PELÍCULA SELECCIONADA</p>
                            <h3 class="mt-1 text-lg font-bold">
                                {{ $funcion->pelicula->titulo }}
                            </h3>
                            <p class="mt-1 text-sm text-white/80">
                                {{ $funcion->sala->nombre_sala }}
                            </p>
                        </div>

                        <div class="my-5 space-y-3 text-sm">
                            <div>
                                <p class="text-gray-500">Fecha y hora</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $funcion->fecha }} · {{ $funcion->hora_inicio }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Asientos seleccionados</p>
                                <p class="font-semibold text-gray-800">
                                    {{ implode(', ', $asientos) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Cantidad de entradas</p>
                                <p class="font-semibold text-gray-800">
                                    {{ count($asientos) }}
                                </p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 py-4">
                            <p class="mb-3 font-bold text-gray-800">
                                Productos de confitería
                            </p>

                            @forelse ($productosConfiteria as $producto)
                            <div class="mb-2 flex justify-between gap-3 text-sm">
                                <span class="text-gray-600">
                                    {{ $producto->nombre }} × {{ $producto->cantidad }}
                                </span>
                                <span class="font-semibold">
                                    S/ {{ number_format($producto->subtotal, 2) }}
                                </span>
                            </div>
                            @empty
                            <p class="text-sm text-gray-500">
                                No agregaste productos.
                            </p>
                            @endforelse
                        </div>

                        <div class="space-y-3 border-t border-gray-200 py-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Entradas</span>
                                <span class="font-semibold">
                                    S/ {{ number_format($totalEntradas, 2) }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Confitería</span>
                                <span class="font-semibold">
                                    S/ {{ number_format($totalConfiteria, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-4">
                            <p class="text-sm text-gray-500">Total a pagar</p>
                            <p class="mt-1 text-3xl font-extrabold text-orange-500">
                                S/ {{ number_format($total, 2) }}
                            </p>
                        </div>

                        <button type="submit"
                            id="botonConfirmar"
                            class="mt-6 w-full rounded-xl bg-[#F28C45] px-5 py-4 font-bold text-white shadow transition hover:bg-[#F28C45]/90">
                            Confirmar compra
                        </button>

                        <p class="mt-3 text-center text-xs text-gray-400">
                            Al continuar, confirmarás la compra.
                        </p>

                    </div>
                </aside>

            </div>

        </form>

    </main>

    {{-- INTERACCIÓN DE LOS MÉTODOS DE PAGO --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const opciones = document.querySelectorAll('input[name="metodo_pago"]');

            const paneles = {
                yape: document.getElementById('panelYape'),
                plin: document.getElementById('panelPlin'),
                tarjeta: document.getElementById('panelTarjeta')
            };

            const formulario = document.getElementById('formularioPago');


            function actualizarMetodo() {
                const seleccionado = document.querySelector('input[name="metodo_pago"]:checked');

                Object.entries(paneles).forEach(([metodo, panel]) => {
                    panel.classList.add('hidden');

                    // Deshabilitar todos los campos de los paneles ocultos.
                    panel.querySelectorAll('input').forEach(campo => {
                        campo.disabled = true;
                    });
                });

                if (seleccionado && paneles[seleccionado.value]) {
                    const panelActivo = paneles[seleccionado.value];

                    panelActivo.classList.remove('hidden');

                    // Habilitar únicamente los campos del método seleccionado.
                    panelActivo.querySelectorAll('input').forEach(campo => {
                        campo.disabled = false;
                    });
                }
            }


            opciones.forEach(opcion => {
                opcion.addEventListener('change', actualizarMetodo);
            });

            actualizarMetodo();

            // Referencias de la vista previa de tarjeta.
            const titular = document.getElementById('titular');
            const numero = document.getElementById('numeroTarjeta');
            const vencimiento = document.getElementById('vencimiento');

            titular.addEventListener('input', function() {
                document.getElementById('previewTitular').textContent =
                    this.value.trim().toUpperCase() || 'NOMBRE DEL TITULAR';
            });

            numero.addEventListener('input', function() {
                let valor = this.value.replace(/\D/g, '').substring(0, 16);
                this.value = valor.replace(/(.{4})/g, '$1 ').trim();

                document.getElementById('previewNumero').textContent =
                    this.value || '•••• •••• •••• ••••';
            });

            vencimiento.addEventListener('input', function() {
                let valor = this.value.replace(/\D/g, '').substring(0, 4);

                if (valor.length > 2) {
                    valor = valor.substring(0, 2) + '/' + valor.substring(2);
                }

                this.value = valor;

                document.getElementById('previewFecha').textContent =
                    valor || 'MM/AA';
            });

            document.getElementById('cvv').addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').substring(0, 4);
            });

            // Validación visual del formulario ficticio.
            formulario.addEventListener('submit', function(event) {

                const metodo = document.querySelector('input[name="metodo_pago"]:checked');

                if (!metodo) {
                    event.preventDefault();
                    alert('Selecciona un método de pago.');
                    return;
                }

                // Validación de Yape.
                if (metodo.value === 'yape') {

                    const numeroOperacion = document.getElementById('numeroOperacionYape').value.trim();
                    const codigoSeguridad = document.getElementById('codigoSeguridadYape').value.trim();

                    if (!/^\d{8}$/.test(numeroOperacion)) {
                        event.preventDefault();
                        alert('El número de operación de Yape debe contener exactamente 8 dígitos.');
                        document.getElementById('numeroOperacionYape').focus();
                        return;
                    }

                    if (!/^\d{3}$/.test(codigoSeguridad)) {
                        event.preventDefault();
                        alert('El código de seguridad de Yape debe contener exactamente 3 dígitos.');
                        document.getElementById('codigoSeguridadYape').focus();
                        return;
                    }
                }

                // Validación de Plin.
                if (metodo.value === 'plin') {

                    const numeroOperacion = document.getElementById('numeroOperacionPlin').value.trim();

                    if (!/^(?:\d{6}|\d{8})$/.test(numeroOperacion)) {
                        event.preventDefault();
                        alert('El número de operación de Plin debe contener exactamente 6 u 8 dígitos.');
                        document.getElementById('numeroOperacionPlin').focus();
                        return;
                    }
                }

                // Validación de Tarjeta.
                if (metodo.value === 'tarjeta') {

                    const nombre = titular.value.trim();
                    const numeroLimpio = numero.value.replace(/\D/g, '');
                    const fecha = vencimiento.value;
                    const cvv = document.getElementById('cvv').value;

                    const partes = fecha.split('/');
                    const mes = Number(partes[0]);
                    const año = 2000 + Number(partes[1]);

                    if (nombre.length < 3) {
                        event.preventDefault();
                        alert('Ingresa un nombre para el titular.');
                        titular.focus();
                        return;
                    }

                    if (numeroLimpio.length !== 16) {
                        event.preventDefault();
                        alert('El número de la tarjeta debe contener 16 dígitos.');
                        numero.focus();
                        return;
                    }

                    // Comprobar que el formato sea MM/AA.
                    if (!/^\d{2}\/\d{2}$/.test(fecha) || mes < 1 || mes > 12) {
                        event.preventDefault();
                        alert('Ingresa una fecha válida en formato MM/AA.');
                        vencimiento.focus();
                        return;
                    }

                    // Obtener el mes y año actuales.
                    const fechaActual = new Date();
                    const mesActual = fechaActual.getMonth() + 1;
                    const añoActual = fechaActual.getFullYear();

                    // Comprobar si la tarjeta está vencida.
                    if (
                        año < añoActual ||
                        (año === añoActual && mes < mesActual)
                    ) {
                        event.preventDefault();
                        alert('La tarjeta está vencida. Utiliza una fecha futura.');
                        vencimiento.focus();
                        return;
                    }

                    if (!/^\d{3,4}$/.test(cvv)) {
                        event.preventDefault();
                        alert('El CVV debe tener 3 o 4 dígitos.');
                        document.getElementById('cvv').focus();
                        return;
                    }
                }
            });

        });
    </script>

</x-layout-cinetec>