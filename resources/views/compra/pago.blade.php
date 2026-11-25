
{{--
    CINETEC - PAGO SIMULADO

    GLAB 10: Vistas Blade y Tailwind CSS.
    GLAB 13: Formulario POST y validaciones.
--}}

<x-layout-cinetec>

    {{-- ENCABEZADO --}}
{{-- Encabezado azul petróleo de CineTec --}}
    <header class="bg-[#102A36] px-6 py-6 text-white">

        <div class="mx-auto max-w-6xl">

            <h1 class="text-3xl font-bold">
                Finalizar compra
            </h1>

            <p>
                Verifica tus datos y elige un método de pago de demostración.
            </p>

        </div>

    </header>

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="mx-auto max-w-6xl px-6 py-8">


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

            <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">

                @foreach ($errors->all() as $error)

                    <p>
                        {{ $error }}
                    </p>

                @endforeach

            </div>

        @endif

        {{-- FORMULARIO DE CONFIRMACIÓN DE COMPRA --}}
        <form method="POST"
              action="{{ route('confirmar') }}"
              class="grid gap-5 md:grid-cols-2">

            {{-- PROTECCIÓN CSRF --}}
            @csrf

            {{-- IDENTIFICADOR DE LA FUNCIÓN --}}
            <input type="hidden"
                   name="funcion_id"
                   value="{{ $funcion->id }}">

            {{-- ASIENTOS SELECCIONADOS --}}
            @foreach ($asientos as $asiento)

                <input type="hidden"
                       name="asientos[]"
                       value="{{ $asiento }}">

            @endforeach

            {{-- MÉTODOS DE PAGO --}}
            <section class="rounded-lg bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Método de pago
                </h2>

                {{-- Valores compatibles con el campo metodo_pago de MySQL. --}}

                {{-- YAPE --}}
                <label class="mb-3 block rounded-lg border p-4">

                    <input type="radio"
                           name="metodo_pago"
                           value="yape"
                           required
                           @checked(old('metodo_pago') === 'yape')>

                    Yape

                </label>

                {{-- PLIN --}}
                <label class="mb-3 block rounded-lg border p-4">

                    <input type="radio"
                           name="metodo_pago"
                           value="plin"
                           @checked(old('metodo_pago') === 'plin')>

                    Plin

                </label>

                {{-- TARJETA --}}
                <label class="block rounded-lg border p-4">

                    <input type="radio"
                           name="metodo_pago"
                           value="tarjeta"
                           @checked(old('metodo_pago') === 'tarjeta')>

                    Tarjeta de débito o crédito

                </label>

                {{-- INFORMACIÓN DEL PAGO --}}
                <p class="mt-4 text-sm text-gray-600">
                    No se procesa dinero real ni se solicitan datos de tarjetas.
                </p>

            </section>

            {{-- RESUMEN FINAL --}}
            <section class="rounded-lg bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Resumen final
                </h2>

                {{-- PELÍCULA --}}
                <p class="mb-2">
                    <strong>Película:</strong>
                    {{ $funcion->pelicula->titulo }}
                </p>

                {{-- FECHA --}}
                <p class="mb-2">
                    <strong>Fecha:</strong>
                    {{ $funcion->fecha }}
                </p>

                {{-- HORA --}}
                <p class="mb-2">
                    <strong>Hora:</strong>
                    {{ $funcion->hora_inicio }}
                </p>

                {{-- SALA --}}
                <p class="mb-2">
                    <strong>Sala:</strong>
                    {{ $funcion->sala->nombre_sala }}
                </p>

                {{-- ASIENTOS --}}
                <p class="mb-2">
                    <strong>Asientos:</strong>
                    {{ implode(', ', $asientos) }}
                </p>

                {{-- COSTO DE ENTRADAS --}}
                <p class="mb-2">
                    <strong>Entradas:</strong>
                    S/ {{ number_format($total, 2) }}
                </p>

                {{-- CONFITERÍA --}}
                <p class="mb-3">
                    Confitería: S/ 0.00
                </p>

                {{-- TOTAL A PAGAR --}}
                <p class="mb-5 border-t pt-4 text-xl font-bold">
                    Total: S/ {{ number_format($total, 2) }}
                </p>

                {{-- CONFIRMAR COMPRA --}}
                <button type="submit"
                        class="w-full rounded bg-marca px-4 py-3 font-bold text-white">

                    Confirmar compra simulada

                </button>

            </section>

        </form>

    </main>

</x-layout-cinetec>
