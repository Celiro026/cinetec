
{{-- LABORATORIO 10: Vista Blade y estilos de CineTec --}}
{{-- LABORATORIO 13: Formulario POST, CSRF y validaciones --}}

<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. ENCABEZADO DE LA PÁGINA                    --}}
    {{-- ============================================ --}}

    <header class="bg-marca px-6 py-6 text-white">

        <div class="mx-auto max-w-6xl">

            <h1 class="text-3xl font-bold">
                Finalizar compra
            </h1>

            <p>
                Verifica tus datos y elige el método de pago de demostración.
            </p>

        </div>

    </header>


    {{-- ============================================ --}}
    {{-- 2. CONTENIDO PRINCIPAL                        --}}
    {{-- ============================================ --}}

    <main class="mx-auto max-w-6xl px-6 py-8">


        {{-- ======================================== --}}
        {{-- 3. INDICADOR DE PROGRESO                 --}}
        {{-- ETAPA ACTUAL: PAGO                       --}}
        {{-- ======================================== --}}

        <div class="mb-6 flex flex-wrap gap-3 text-sm font-semibold">

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                1. Película y función
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                2. Asientos
            </span>

            <span class="rounded-full bg-white px-4 py-2 text-gray-500 shadow-sm">
                3. Carrito
            </span>

            <span class="rounded-full bg-marca px-4 py-2 text-white shadow-sm">
                4. Pago
            </span>

        </div>


        {{-- ======================================== --}}
        {{-- 4. FORMULARIO DE CONFIRMACIÓN            --}}
        {{-- LABORATORIO 13: POST Y CSRF              --}}
        {{-- ======================================== --}}

        <form
            method="POST"
            action="{{ route('confirmar') }}"
            class="grid gap-5 md:grid-cols-2"
        >

            {{-- Token CSRF de Laravel --}}
            @csrf


            {{-- ID de la función seleccionada --}}
            <input
                type="hidden"
                name="funcion_id"
                value="{{ $funcion->id }}"
            >


            {{-- Asientos elegidos --}}
            @foreach ($asientos as $asiento)

                <input
                    type="hidden"
                    name="asientos[]"
                    value="{{ $asiento }}"
                >

            @endforeach


            {{-- ==================================== --}}
            {{-- 5. MÉTODOS DE PAGO                   --}}
            {{-- ==================================== --}}

            <section class="rounded-lg bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Método de pago
                </h2>


                {{-- Yape / Plin --}}
                <label class="mb-3 block rounded-lg border p-4">

                    <input
                        type="radio"
                        name="metodo_pago"
                        value="yape"
                        required
                    >

                    Yape / Plin (demostración)

                </label>


                {{-- Tarjeta --}}
                <label class="mb-3 block rounded-lg border p-4">

                    <input
                        type="radio"
                        name="metodo_pago"
                        value="tarjeta"
                    >

                    Tarjeta de débito o crédito (demostración)

                </label>


                {{-- Pago en boletería --}}
                <label class="block rounded-lg border p-4">

                    <input
                        type="radio"
                        name="metodo_pago"
                        value="boleteria"
                    >

                    Pago en boletería (demostración)

                </label>


                {{-- Aviso sobre pagos de demostración --}}
                <p class="mt-4 text-sm text-gray-600">
                    Esta pantalla no procesa pagos reales
                    ni solicita datos de tarjetas.
                </p>


                {{-- Mensajes de validación --}}
                @if ($errors->any())

                    <p class="mt-4 text-red-600">
                        Verifica la selección del medio de pago.
                    </p>

                @endif

            </section>


            {{-- ==================================== --}}
            {{-- 6. RESUMEN FINAL                     --}}
            {{-- ==================================== --}}

            <section class="rounded-lg bg-white p-6 shadow-md">

                <h2 class="mb-5 text-xl font-bold text-petroleo">
                    Resumen final
                </h2>


                {{-- Nombre de la película --}}
                <p class="mb-2">

                    <strong>Película:</strong>
                    {{ $funcion->pelicula->titulo }}

                </p>


                {{-- Fecha de la función --}}
                <p class="mb-2">

                    <strong>Fecha:</strong>
                    {{ $funcion->fecha }}

                </p>


                {{-- Asientos seleccionados --}}
                <p class="mb-2">

                    <strong>Asientos:</strong>
                    {{ implode(', ', $asientos) }}

                </p>


                {{-- Precio total de entradas --}}
                <p class="mb-2">

                    Entradas:
                    S/ {{ number_format($total, 2) }}

                </p>


                {{-- Confitería pendiente de integración --}}
                <p class="mb-3">
                    Confitería: S/ 0.00
                </p>


                {{-- Total final --}}
                <p class="mb-5 border-t pt-4 text-xl font-bold">

                    Total:
                    S/ {{ number_format($total, 2) }}

                </p>


                {{-- ==================================== --}}
                {{-- 7. CONFIRMAR DEMOSTRACIÓN           --}}
                {{-- ==================================== --}}

                <button
                    type="submit"
                    class="w-full rounded bg-marca px-4 py-3 font-bold text-white"
                >
                    Confirmar demostración
                </button>

            </section>

        </form>

    </main>

</x-layout-cinetec>
