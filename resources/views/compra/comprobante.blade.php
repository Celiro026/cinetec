
{{-- LABORATORIO 10: Vista Blade con el layout de CineTec --}}
<x-layout-cinetec>

    {{-- ============================================ --}}
    {{-- 1. CONTENIDO PRINCIPAL                        --}}
    {{-- ============================================ --}}

    {{-- IMPORTANTE:
         Este comprobante es demostrativo.
         No registra una venta real ni genera un código QR.
    --}}

    <main class="mx-auto max-w-3xl px-6 py-12">

        {{-- Contenedor principal del comprobante --}}
        <div class="rounded-lg bg-white p-10 text-center shadow-md">


            {{-- ==================================== --}}
            {{-- 2. ICONO DE CONFIRMACIÓN             --}}
            {{-- ==================================== --}}

            <div class="mx-auto mb-5 w-14 rounded-full bg-blue-100 p-4 text-2xl text-marca">
                ✓
            </div>


            {{-- ==================================== --}}
            {{-- 3. MENSAJE DE CONFIRMACIÓN           --}}
            {{-- ==================================== --}}

            <h1 class="text-2xl font-bold text-petroleo">
                ¡Demostración completada!
            </h1>

            <p class="mt-3 text-sm text-gray-600">
                Esta pantalla muestra cómo se vería una confirmación.
                No se ha realizado una compra ni se han bloqueado asientos.
            </p>


            {{-- ==================================== --}}
            {{-- 4. INFORMACIÓN DE LA PELÍCULA        --}}
            {{-- ==================================== --}}

            {{-- Nombre de la película seleccionada --}}
            <h2 class="mt-6 text-xl font-bold">

                {{ $funcion->pelicula->titulo }}

            </h2>


            {{-- Fecha, horario y sala --}}
            <p class="mt-3">

                {{ $funcion->fecha }}
                ·
                {{ $funcion->hora_inicio }}
                ·
                {{ $funcion->sala->nombre_sala }}

            </p>


            {{-- ==================================== --}}
            {{-- 5. ASIENTOS SELECCIONADOS            --}}
            {{-- ==================================== --}}

            <p class="mt-2">

                Asientos:
                {{ implode(', ', $asientos) }}

            </p>


            {{-- ==================================== --}}
            {{-- 6. MÉTODO DE PAGO                    --}}
            {{-- ==================================== --}}

            <p class="mt-2">

                Método elegido:
                {{ $metodo }}

            </p>


            {{-- ==================================== --}}
            {{-- 7. TOTAL DE LA DEMOSTRACIÓN          --}}
            {{-- ==================================== --}}

            <p class="mt-4 text-2xl font-bold">

                Total de muestra:
                S/ {{ number_format($total, 2) }}

            </p>


            {{-- ==================================== --}}
            {{-- 8. CÓDIGO QR PENDIENTE               --}}
            {{-- ==================================== --}}

            {{-- El QR se implementará posteriormente,
                 conforme al alcance académico del proyecto.
            --}}

            <div class="mx-auto mt-6 max-w-sm rounded-lg border p-5 text-sm text-gray-600">

                QR pendiente de implementación y aprobación
                conforme al alcance del curso.

            </div>


            {{-- ==================================== --}}
            {{-- 9. BOTÓN PARA VOLVER AL INICIO       --}}
            {{-- ==================================== --}}

            <a
                href="{{ route('inicio') }}"
                class="mt-6 inline-block rounded bg-marca px-6 py-3 font-bold text-white"
            >
                Volver al inicio
            </a>

        </div>

    </main>

</x-layout-cinetec>
