<x-layout-cinetec>

    <div class="min-h-screen bg-[#F6F4EF]">

        {{-- BANNER PRINCIPAL --}}
        <section class="bg-[#102A36] px-5 py-10 text-white sm:py-14">
            <div class="mx-auto max-w-6xl">

                <span class="mb-3 inline-block rounded-full bg-[#F28C45]/20 px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#F28C45]">
                    Vive la experiencia CineTec
                </span>

                <h1 class="text-3xl font-extrabold sm:text-4xl">
                    Nuestra Confitería
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-gray-300 sm:text-base">
                    Encuentra tus snacks favoritos, bebidas y mucho más
                    para disfrutar al máximo de tu película.
                </p>

            </div>
        </section>


        {{-- CONTENIDO PRINCIPAL --}}
        <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">

            {{-- MENSAJES DEL CARRITO --}}
            <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-3">
                @if (session('success'))
                    <div
                        id="toast-confiteria"
                        class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-white px-5 py-4 text-sm font-bold text-[#102A36] shadow-2xl transition-all duration-500"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs text-white">
                            ✓
                        </span>
                        <span>{{ session('success') }}</span>
                        <button
                            type="button"
                            onclick="this.parentElement.remove()"
                            class="ml-2 text-gray-400 hover:text-gray-600"
                        >
                            ✕
                        </button>
                    </div>
                @endif
            </div>

            @if(session('error'))
            <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-700">
                ⚠ {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif


            {{-- ENCABEZADO --}}
            <div class="mb-7">
                <h2 class="text-2xl font-extrabold text-[#102A36]">
                    Explora nuestros productos
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Descubre nuestra selección de productos disponibles.
                </p>
            </div>


            {{-- BUSCADOR --}}
            <form method="GET" action="{{ route('confiteria') }}"
                class="mb-7 flex flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>
                    </span>

                    <input
                        type="text"
                        name="buscar"
                        value="{{ $buscar }}"
                        placeholder="Buscar canchitas, bebidas, chocolates..."
                        class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-12 pr-4 text-sm outline-none transition focus:border-[#F28C45] focus:ring-2 focus:ring-[#F28C45]/20">

                </div>

                @if($categoria)
                <input type="hidden" name="categoria" value="{{ $categoria }}">
                @endif

                <button
                    type="submit"
                    class="rounded-xl bg-[#F28C45] px-7 py-3 font-bold text-[#102A36] transition hover:bg-[#E67832]">
                    Buscar
                </button>

            </form>


            {{-- CATEGORÍAS --}}
            <section class="mb-9">

                <h3 class="mb-4 text-lg font-bold text-[#102A36]">
                    Categorías
                </h3>

                <div class="flex flex-wrap gap-3">

                    {{-- TODAS LAS CATEGORÍAS --}}
                    <a
                        href="{{ route('confiteria', ['buscar' => $buscar]) }}"
                        class="rounded-xl border px-5 py-3 text-sm font-semibold transition
                        {{ !$categoria ? 'border-[#102A36] bg-[#102A36] text-white' : 'border-gray-200 bg-white text-[#214653] hover:border-[#F28C45]' }}">
                        ✨ Todos
                    </a>

                    {{-- CATEGORÍAS DINÁMICAS --}}
                    @foreach($categorias as $cat)

                    <a
                        href="{{ route('confiteria', ['categoria' => $cat, 'buscar' => $buscar]) }}"
                        class="rounded-xl border px-5 py-3 text-sm font-semibold transition
                            {{ $categoria === $cat ? 'border-[#102A36] bg-[#102A36] text-white' : 'border-gray-200 bg-white text-[#214653] hover:border-[#F28C45]' }}">
                        {{ $cat }}
                    </a>

                    @endforeach

                </div>

            </section>


            {{-- LISTADO DE PRODUCTOS --}}
            <section>

                <div class="mb-5 flex flex-wrap items-center justify-between gap-2">

                    <h3 class="text-xl font-extrabold text-[#102A36]">
                        Nuestros productos
                    </h3>

                    <span class="rounded-full bg-[#102A36]/10 px-4 py-2 text-xs font-bold text-[#214653]">
                        {{ $productos->count() }}
                        producto(s) disponible(s)
                    </span>

                </div>


                @if($productos->isNotEmpty())

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                    @foreach($productos as $producto)

                    <article class="group overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                        {{-- IMAGEN --}}
                        <div class="flex h-56 items-center justify-center overflow-hidden bg-white p-5">

                            @if($producto->imagen)

                            <img
                                src="{{ asset($producto->imagen) }}"
                                alt="{{ $producto->nombre }}"
                                class="h-full w-full object-contain transition duration-500 group-hover:scale-105"
                                loading="lazy">

                            @else

                            <div class="flex h-full w-full items-center justify-center bg-[#F6F4EF] text-6xl">
                                🍿
                            </div>

                            @endif

                        </div>


                        {{-- INFORMACIÓN --}}
                        <div class="p-5">

                            <span class="inline-block rounded-full bg-[#F28C45]/15 px-3 py-1 text-xs font-semibold text-[#B85F25]">
                                {{ $producto->categoria }}
                            </span>

                            <h4 class="mt-3 text-lg font-extrabold text-[#102A36]">
                                {{ $producto->nombre }}
                            </h4>

                            <div class="mt-4 flex items-center justify-between">

                                <span class="text-xl font-extrabold text-[#F28C45]">
                                    S/ {{ number_format((float) $producto->precio, 2) }}
                                </span>

                                <span class="rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-green-700">
                                    Disponible
                                </span>

                            </div>


                            {{-- SELECCIONAR CANTIDAD Y AGREGAR AL CARRITO --}}
                            <form action="{{ route('confiteria.agregar') }}" method="POST" class="form-agregar-carrito mt-5">
                                @csrf

                                <input
                                    type="hidden"
                                    name="producto_id"
                                    value="{{ $producto->id }}">

                                <label class="mb-2 block text-sm font-semibold text-[#214653]">
                                    Cantidad
                                </label>


                                <div class="flex items-center justify-center gap-3">

                                    {{-- RESTAR CANTIDAD --}}
                                    <button
                                        type="button"
                                        onclick="this.parentElement.querySelector('input[name=cantidad]').value = Math.max(1, Number(this.parentElement.querySelector('input[name=cantidad]').value) - 1)"
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-[#F6F4EF] text-lg font-bold text-[#102A36] transition hover:bg-gray-200">
                                        −
                                    </button>

                                    {{-- CANTIDAD --}}
                                    <input
                                        type="number"
                                        name="cantidad"
                                        value="1"
                                        min="1"
                                        max="{{ $producto->stock }}"
                                        required
                                        class="h-10 w-16 rounded-xl border border-gray-200 text-center text-sm font-bold text-[#102A36] outline-none focus:border-[#F28C45] focus:ring-2 focus:ring-[#F28C45]/20">

                                    {{-- SUMAR CANTIDAD --}}
                                    <button
                                        type="button"
                                        onclick="this.parentElement.querySelector('input[name=cantidad]').value = Math.min(Number(this.parentElement.querySelector('input[name=cantidad]').max), Number(this.parentElement.querySelector('input[name=cantidad]').value) + 1)"
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F28C45] text-lg font-bold text-[#102A36] transition hover:bg-[#E67832]">
                                        +
                                    </button>

                                </div>

                                {{-- BOTÓN AGREGAR AL CARRITO --}}
                                <button
                                    type="submit"
                                    class="mt-4 w-full rounded-xl bg-[#102A36] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#214653]">
                                    Agregar al carrito
                                </button>

                            </form>

                        </div>

                    </article>

                    @endforeach

                </div>

                @else

                {{-- SIN RESULTADOS --}}
                <div class="rounded-2xl border border-gray-200 bg-white px-5 py-16 text-center">

                    <div class="mb-4 text-5xl">
                        🔎
                    </div>

                    <h3 class="text-xl font-bold text-[#102A36]">
                        No encontramos productos
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                        No hay productos que coincidan con tu búsqueda.
                        Prueba con otro nombre o selecciona otra categoría.
                    </p>

                    <a
                        href="{{ route('confiteria') }}"
                        class="mt-6 inline-block rounded-xl bg-[#F28C45] px-6 py-3 font-bold text-[#102A36] transition hover:bg-[#E67832]">
                        Ver todos los productos
                    </a>

                </div>

                @endif

            </section>


            {{-- MENSAJE INFERIOR --}}
            <div class="mt-12 rounded-2xl bg-[#102A36] px-6 py-8 text-center text-white">

                <h3 class="text-xl font-bold">
                    ¡Disfruta tu película favorita!
                </h3>

                <p class="mt-2 text-sm text-gray-300">
                    En CineTec queremos que cada visita sea una experiencia especial.
                </p>

            </div>

        </main>

    </div>


    {{-- SCRIPT PARA AGREGAR SIN RECARGAR NI SUBIR LA PANTALLA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastContainer = document.getElementById('toast-container');

            function mostrarToast(mensaje, esError = false) {
                if (!toastContainer) return;

                toastContainer.innerHTML = '';

                const toast = document.createElement('div');
                toast.className = `flex items-center gap-3 rounded-2xl border ${esError ? 'border-red-200' : 'border-emerald-200'} bg-white px-5 py-4 text-sm font-bold text-[#102A36] shadow-2xl transition-all duration-300 translate-y-4 opacity-0`;

                toast.innerHTML = `
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full ${esError ? 'bg-red-600' : 'bg-emerald-600'} text-xs text-white">
                        ${esError ? '✕' : '✓'}
                    </span>
                    <span>${mensaje}</span>
                    <button type="button" class="ml-2 text-gray-400 hover:text-gray-600" onclick="this.parentElement.remove()">
                        ✕
                    </button>
                `;

                toastContainer.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.classList.remove('translate-y-4', 'opacity-0');
                });

                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-4');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            document.querySelectorAll('.form-agregar-carrito').forEach(function (form) {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();

                    const boton = form.querySelector('button[type="submit"]');
                    const inputCantidad = form.querySelector('input[name="cantidad"]');

                    if (boton.disabled) return;

                    const textoOriginal = boton.textContent.trim();
                    boton.disabled = true;
                    boton.textContent = 'Agregando...';
                    boton.classList.add('opacity-75');

                    try {
                        const formData = new FormData(form);
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            credentials: 'same-origin',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (response.ok) {
                            mostrarToast('Producto agregado al carrito correctamente.');
                            if (inputCantidad) {
                                inputCantidad.value = 1;
                            }
                        } else if (response.status === 422) {
                            const data = await response.json().catch(() => null);
                            const msg = data?.message || 'La cantidad supera el stock disponible.';
                            mostrarToast(msg, true);
                        } else {
                            mostrarToast('No se pudo agregar el producto al carrito.', true);
                        }
                    } catch (error) {
                        mostrarToast('Error de conexión al agregar el producto.', true);
                    } finally {
                        boton.disabled = false;
                        boton.textContent = textoOriginal;
                        boton.classList.remove('opacity-75');
                    }
                });
            });
        });
    </script>

</x-layout-cinetec>