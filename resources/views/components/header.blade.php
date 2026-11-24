<header class="sticky top-0 z-50 w-full bg-[#F6F4EF] shadow-md">

    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3 lg:px-8">

        <!-- Logo CineTec -->
        <a href="{{ route('inicio') }}" class="shrink-0">
            <img
                src="{{ asset('img/logo_cinetec.png') }}"
                alt="CineTec - Más que cine"
                class="h-12 w-auto object-contain sm:h-14"
            >
        </a>

        <!-- Navegación para computadora -->
        <div class="hidden items-center gap-7 md:flex">

            <a href="{{ route('inicio') }}"
               class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                Inicio
            </a>

            <a href="{{ route('cartelera') }}"
               class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                Cartelera
            </a>

            <!-- Pendiente: crear ruta de Confitería -->
            <a href="{{ route('confiteria') }}">
                Confitería
            </a>

            <a href="{{ route('nosotros') }}"
               class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                Nosotros
            </a>

        </div>

        <!-- Acciones de usuario y carrito -->
        <div class="flex items-center gap-3">

            @auth
                                <!-- Usuario con sesión: menú de perfil -->
                <details data-menu-usuario class="group relative hidden md:block">

                    <summary
                        class="flex cursor-pointer list-none items-center gap-2 rounded-full border-2 border-[#102A36]
                               px-4 py-2 font-semibold text-[#102A36] transition
                               hover:bg-[#102A36] hover:text-white [&::-webkit-details-marker]:hidden">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             class="h-5 w-5"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21a7 7 0 0 1 14 0"/>
                        </svg>

                        {{-- Primer nombre del usuario --}}
                        <span class="max-w-[8rem] truncate">
                            {{ explode(' ', auth()->user()->name)[0] }}
                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             class="h-4 w-4 transition group-open:rotate-180"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>

                    </summary>

                    {{-- Menú desplegable --}}
                    <div class="absolute right-0 z-50 mt-2 w-56 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg">

                        <div class="border-b border-gray-100 px-4 py-3">
                            <p class="truncate text-sm font-bold text-[#102A36]">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="truncate text-xs text-gray-500">
                                {{ auth()->user()->email }}
                            </p>
                        </div>

                        <a href="{{ route('cliente.perfil') }}"
                           class="block px-4 py-3 text-sm font-semibold text-[#102A36] transition hover:bg-gray-100">
                            Mi perfil
                        </a>

                        <a href="{{ route('cliente.compras') }}"
                           class="block px-4 py-3 text-sm font-semibold text-[#102A36] transition hover:bg-gray-100">
                            Mis compras
                        </a>

                        {{-- Solo para el administrador --}}
                        @if (auth()->user()->hasRole('Administrador'))
                            <a href="{{ route('admin.peliculas.index') }}"
                               class="block px-4 py-3 text-sm font-semibold text-[#102A36] transition hover:bg-gray-100">
                                Administración
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100">
                            @csrf

                            <button type="submit"
                                    class="block w-full px-4 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                Cerrar sesión
                            </button>
                        </form>

                    </div>

                </details>

                {{-- Cierra el menú al hacer clic fuera de él --}}
                <script>
                    document.addEventListener('click', function (e) {
                        document.querySelectorAll('details[data-menu-usuario][open]').forEach(function (menu) {
                            if (!menu.contains(e.target)) {
                                menu.removeAttribute('open');
                            }
                        });
                    });
                </script>
            @else
                <!-- Sin sesión - Mi cuenta: texto e icono en computadora -->
                <a href="{{ url('/login') }}"
                   class="hidden items-center gap-2 rounded-full border-2 border-[#102A36]
                          px-5 py-2 font-semibold text-[#102A36] transition
                          hover:bg-[#102A36] hover:text-white md:flex">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21a7 7 0 0 1 14 0"/>

                    </svg>

                    Mi cuenta
                </a>

                <!-- Sin sesión - Mi cuenta: solo icono en celular -->
                <a href="{{ url('/login') }}"
                   aria-label="Mi cuenta"
                   class="flex h-10 w-10 items-center justify-center rounded-full
                          text-[#102A36] transition hover:bg-gray-200 md:hidden">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         class="h-6 w-6"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21a7 7 0 0 1 14 0"/>

                    </svg>
                </a>
            @endauth

            <!-- Carrito -->
            <!-- Pendiente: confirmar o crear ruta de Carrito -->
            <a href="{{ route('carrito') }}"
               aria-label="Carrito de compras"
               class="flex h-10 w-10 items-center justify-center rounded-full
                      bg-[#F28C45] text-white transition hover:bg-[#e67830]
                      md:h-11 md:w-auto md:gap-2 md:px-5">

                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>

                </svg>

                <span class="hidden md:inline">Carrito</span>
            </a>

            <!-- Botón hamburguesa: solo celular -->
            <button
                type="button"
                id="menu-toggle"
                aria-label="Abrir menú"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="flex h-10 w-10 items-center justify-center rounded-lg
                       text-[#102A36] transition hover:bg-gray-200 md:hidden">

                <!-- Icono menú -->
                <svg id="menu-open-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     class="h-7 w-7"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round">

                    <path d="M4 6h16M4 12h16M4 18h16"/>

                </svg>

                <!-- Icono cerrar -->
                <svg id="menu-close-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     class="hidden h-7 w-7"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round">

                    <path d="m18 6-12 12M6 6l12 12"/>

                </svg>

            </button>

        </div>

    </nav>

    <!-- Menú desplegable para celular -->
    <div id="mobile-menu"
         class="hidden border-t border-gray-200 bg-[#F6F4EF] px-6 py-4 md:hidden">

        <div class="flex flex-col gap-4">

            <a href="{{ route('inicio') }}"
               class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                Inicio
            </a>

            <a href="{{ route('cartelera') }}"
               class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                Cartelera
            </a>

            <!-- Pendiente: crear ruta de Confitería -->
            <a href="#"
               class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                Confitería
            </a>

            <a href="{{ route('nosotros') }}"
               class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                Nosotros
            </a>

            @auth
                <!-- Mi cuenta en el menú del celular -->
                <a href="{{ route('cliente.perfil') }}"
                   class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                    Mi perfil
                </a>

                <a href="{{ route('cliente.compras') }}"
                   class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                    Mis compras
                </a>

                @if (auth()->user()->hasRole('Administrador'))
                    <a href="{{ route('admin.peliculas.index') }}"
                       class="font-semibold text-[#102A36] transition hover:text-[#0F9BA8]">
                        Administración
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="font-semibold text-red-600 transition hover:text-red-700">
                        Cerrar sesión
                    </button>
                </form>
            @endauth

        </div>

    </div>

</header>

<!-- Funcionamiento del menú móvil -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const button = document.getElementById('menu-toggle');
        const menu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open-icon');
        const closeIcon = document.getElementById('menu-close-icon');

        if (button && menu && openIcon && closeIcon) {

            button.addEventListener('click', function () {

                const isOpen = !menu.classList.contains('hidden');

                menu.classList.toggle('hidden');

                openIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');

                button.setAttribute('aria-expanded', String(!isOpen));

                button.setAttribute(
                    'aria-label',
                    isOpen ? 'Abrir menú' : 'Cerrar menú'
                );

            });

        }

    });
</script>