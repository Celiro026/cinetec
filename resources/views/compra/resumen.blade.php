
{{-- Utilizamos el layout principal de CineTec --}}
<x-layout-cinetec>

    {{-- Encabezado del resumen de compra --}}
    <header class="bg-marca px-6 py-8 text-white">
        <div class="mx-auto max-w-6xl">
            <h1 class="text-3xl font-bold">
                Resumen de compra
            </h1>

            <p class="mt-2">
                Revisa los detalles antes de continuar.
            </p>
        </div>
    </header>

    {{-- Contenido principal --}}
    <main class="mx-auto max-w-6xl px-6 py-10">

        <div class="rounded-lg bg-white p-6 shadow-md">

            <h2 class="mb-4 text-xl font-bold">
                Detalle de la compra
            </h2>

            <p class="text-gray-600">
                Aquí se mostrarán la película, la función,
                los asientos y el importe total.
            </p>

        </div>

    </main>

</x-layout-cinetec>
