<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Laboratorio 10: título dinámico con Blade --}}
    <title>@yield('title', 'Administración - CineTec')</title>

    {{-- Laboratorio 10: cargar Tailwind CSS mediante Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    /* Integrar la ilustración al fondo de CineTec */
    #sidebarArt {
        background-color: #003744;
        position: relative;
    }
    /* Desvanecer los bordes de la imagen */
    #sidebarArt::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to bottom,
            #003744 0%,
            transparent 25%,
            transparent 72%,
            #003744 100%
        );
        pointer-events: none;
    }
    /* Barra de desplazamiento delgada del menú lateral
       (al bajar dentro del menú aparece "Cerrar sesión") */
    #adminSidebar {
        scrollbar-width: thin;
        scrollbar-color: #214653 transparent;
    }
</style>

</head>

<body class="min-h-screen bg-[#F6F4EF]">

{{-- ENCABEZADO ADMINISTRATIVO CINETEC --}}
<header class="sticky top-0 z-[60] flex h-24 items-center gap-5
               border-b-[3px] border-[#F28C45]
               bg-[#003744] px-6 py-3 text-white">

    {{-- BOTÓN PARA CONTRAER Y EXPANDIR EL MENÚ --}}
    <button
        type="button"
        onclick="toggleSidebar()"
        title="Mostrar u ocultar menú"
        aria-label="Mostrar u ocultar menú lateral"
        class="shrink-0 text-3xl text-white
               transition hover:text-[#F28C45]">
        ☰
    </button>

    {{-- LOGO CINETEC: REGRESA A LA PÁGINA PRINCIPAL --}}
    <a href="{{ route('inicio') }}"
       title="Volver al inicio de CineTec"
       onclick="sessionStorage.removeItem('cinetecEnAdmin')"
       class="flex shrink-0 items-center">
        <img
            src="{{ asset('img/logo2.png') }}"
            alt="CineTec - Más que cine"
            class="h-16 w-auto max-w-[230px]
                   object-contain
                   transition duration-200 hover:scale-105"
        >
    </a>

    {{-- LÍNEA DIVISORIA VERTICAL --}}
    <div class="hidden h-12 w-px bg-[#43616A] lg:block"></div>

    {{-- IDENTIFICADOR DEL PANEL ADMINISTRATIVO --}}
    <div class="hidden items-center gap-3
                rounded-full border border-[#315560]
                bg-[#214653] px-5 py-3 lg:flex">

        {{-- ICONO CINEMATOGRÁFICO --}}
        <svg
            class="h-6 w-6 shrink-0 text-[#F28C45]"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            viewBox="0 0 24 24">
            <rect x="3" y="7" width="18" height="14" rx="2"/>
            <path d="M3 7 7 3h14l-4 4"/>
            <path d="M8 7 12 3"/>
            <path d="M14 7 18 3"/>
        </svg>
        <span class="whitespace-nowrap text-base font-semibold text-white">
            Panel de Administración
        </span>
    </div>

    {{-- ESPACIO PARA ALINEAR EL PERFIL A LA DERECHA --}}
    <div class="flex-1"></div>

    {{-- PERFIL DEL ADMINISTRADOR AUTENTICADO --}}
    @auth
        <div class="flex shrink-0 items-center gap-3
                    border-l border-[#43616A] pl-5">

            {{-- AVATAR CON LA INICIAL DEL USUARIO --}}
            <div class="flex h-12 w-12 shrink-0
                        items-center justify-center
                        rounded-full bg-[#0F5968]">
                <span class="text-xl font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>

            {{-- NOMBRE Y ROL --}}
            <div class="hidden sm:block">
                <p class="text-sm font-bold text-white">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs font-semibold text-[#F28C45]">
                    Administrador
                </p>
            </div>
        </div>
    @endauth

</header>

    <!-- Contenedor general -->
    <div class="flex min-h-[calc(100vh-96px)]">

        <!-- Menú lateral administrativo -->

        <aside id="adminSidebar"
            class="sticky top-24 h-[calc(100vh-6rem)] self-start
                w-64 shrink-0
                flex flex-col
                overflow-y-auto
                bg-[#003744] text-white
                transition-all duration-300">

                    <nav class="p-6 space-y-3">
                <p class="sidebar-label text-gray-300 text-xs uppercase mb-4">
                    Menú principal
                </p>

                <!-- PELÍCULAS -->
                <a href="{{ route('admin.peliculas.index') }}"
                    title="Películas"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition
                        {{ request()->routeIs('admin.peliculas.*')
                            ? 'bg-[#F28C45] text-white font-bold'
                            : 'text-white hover:bg-[#214653]' }}
                        ">

                    {{-- Ícono --}}
                    <svg class="w-6 h-6 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <path d="M7 4v16M17 4v16M3 9h4M17 9h4M3 15h4M17 15h4" />
                    </svg>
                    <span class="sidebar-label">
                        Películas
                    </span>
                </a>

                {{-- =====================================================
                    MÓDULO FUNCIONES
                    Laboratorio 10: Vistas Blade y Tailwind CSS
                    ===================================================== --}}
                <a href="{{ route('admin.funciones.index') }}"
                    title="Funciones"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition
                        {{ request()->routeIs('admin.funciones.*')
                            ? 'bg-[#F28C45] text-white font-bold'
                            : 'text-white hover:bg-[#214653]' }}
                        ">

                    {{-- Ícono --}}

                    {{-- Ícono --}}
                    <svg class="w-6 h-6 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        viewBox="0 0 24 24">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                        <path d="M13 5v2" />
                        <path d="M13 11v2" />
                        <path d="M13 17v2" />
                    </svg>

                    {{-- Nombre del módulo --}}
                    <span class="sidebar-label">
                        Funciones
                    </span>
                </a>

                <!-- SALAS -->
                <a href="{{ route('admin.salas.index') }}"
                    title="Salas"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition
                        {{ request()->routeIs('admin.salas.*')
                            ? 'bg-[#F28C45] text-white font-bold'
                            : 'text-white hover:bg-[#214653]' }}
                        ">
                    <svg class="w-6 h-6 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="12" rx="2" />
                        <path d="M7 20h10M12 16v4" />
                    </svg>
                    <span class="sidebar-label">
                        Salas
                    </span>
                </a>

                <!-- CONFITERÍA -->
                <a href="{{ route('admin.productos-confiteria.index') }}"
                    title="Confitería"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition
                        {{ request()->routeIs('admin.productos-confiteria.*')
                            ? 'bg-[#F28C45] text-white font-bold'
                            : 'text-white hover:bg-[#214653]' }}
                        ">
                    <svg class="w-6 h-6 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path d="M4 9h16l-2 11H6L4 9Z" />
                        <path d="M8 9c0-3 2-5 4-5s4 2 4 5" />
                    </svg>
                    <span class="sidebar-label">
                        Confitería
                    </span>
                </a>

                <!-- USUARIOS -->

                <!-- Laboratorios 09 y 13: enlace al CRUD de usuarios -->
                <a href="{{ route('admin.usuarios.index') }}"
                    title="Usuarios"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition
                        {{ request()->routeIs('admin.usuarios.*')
                            ? 'bg-[#F28C45] text-white font-bold'
                            : 'text-white hover:bg-[#214653]' }}
                        ">

                    <!-- Icono de usuarios -->
                    <svg class="w-6 h-6 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    <span class="sidebar-label">
                        Usuarios
                    </span>
                </a>
            </nav>

            {{-- VOLVER AL INICIO --}}
            <div class="shrink-0 border-t border-[#214653] px-4 py-3">
                <a href="{{ route('inicio') }}"
                title="Volver a CineTec"
                onclick="sessionStorage.removeItem('cinetecEnAdmin')"
                class="flex w-full items-center gap-3 rounded-lg
                        px-3 py-3 text-white transition
                        hover:bg-[#214653]">

                    {{-- Ícono de inicio --}}
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        viewBox="0 0 24 24">
                        <path d="m3 10 9-7 9 7"/>
                        <path d="M5 9v12h14V9"/>
                        <path d="M9 21v-7h6v7"/>
                    </svg>
                    <span class="sidebar-label whitespace-nowrap">
                        Volver al inicio
                    </span>
                </a>
            </div>


            {{-- DECORACIÓN CINEMATOGRÁFICA INTEGRADA --}}
            <div
                id="sidebarArt"
                class="pointer-events-none relative h-[220px] w-full
                    shrink-0 overflow-hidden"
                aria-hidden="true">

                {{-- Imagen cinematográfica --}}
                <img
                    src="{{ asset('img/imagen.png') }}"
                    alt=""
                    class="absolute inset-0 h-full w-full
                        object-cover object-center"
                >

                {{-- Capa para integrar los colores --}}
                <div class="absolute inset-0 bg-[#003744]/45"></div>

            </div>

            {{-- CERRAR SESIÓN DEL ADMINISTRADOR --}}
            <div class="mt-auto shrink-0 border-t border-[#214653] p-4">
                {{-- Formulario para cerrar la sesión de Laravel --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        title="Cerrar sesión"
                        onclick="sessionStorage.removeItem('cinetecEnAdmin')"
                        class="flex w-full items-center gap-3 rounded-lg
                            p-3 text-red-300 transition
                            hover:bg-[#214653] hover:text-red-200">

                        {{-- Ícono de cerrar sesión --}}
                        <svg
                            class="h-6 w-6 shrink-0"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M10 17l5-5-5-5"/>
                            <path d="M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>

                        {{-- Texto que desaparece al contraer el menú --}}
                        <span class="sidebar-label whitespace-nowrap">
                            Cerrar sesión
                        </span>
                    </button>
                </form>
            </div>

        </aside>

        <!-- CONTENIDO DE CADA CRUD -->

        <!-- Laboratorio 10: contenido dinámico mediante Blade -->
        <main class="flex-1 min-w-0 p-6 md:p-8">
            @yield('content')
        </main>
    </div>

        <script>
            // =====================================================
            // CINETEC - CONTROL DEL MENÚ LATERAL ADMINISTRATIVO
            // =====================================================

            // Aplicar el estado abierto o contraído del menú.
            function aplicarEstadoSidebar(contraido) {

                const sidebar = document.getElementById('adminSidebar');
                const labels = document.querySelectorAll('.sidebar-label');
                const decoracion = document.getElementById('sidebarArt');
                const nav = sidebar?.querySelector('nav');

                if (!sidebar) return;

                // Cambiar el ancho del menú.
                sidebar.classList.toggle('w-64', !contraido);
                sidebar.classList.toggle('w-20', contraido);

                // Ocultar o mostrar los textos.
                labels.forEach(label => {
                    label.classList.toggle('hidden', contraido);
                });

                // Centrar los iconos al contraer el menú.
                sidebar.querySelectorAll('a, button').forEach(elemento => {
                    elemento.classList.toggle('justify-center', contraido);
                });

                // Ajustar los espacios internos de navegación.
                if (nav) {
                    nav.classList.toggle('p-6', !contraido);
                    nav.classList.toggle('p-2', contraido);
                }

                // Ocultar la imagen al contraer el menú.
                if (decoracion) {
                    decoracion.classList.toggle('hidden', contraido);
                }
            }


            // =====================================================
            // CONTRAER O EXPANDIR EL MENÚ
            // =====================================================

            function toggleSidebar() {

                const sidebar = document.getElementById('adminSidebar');

                if (!sidebar) return;

                const contraido = !sidebar.classList.contains('w-20');

                aplicarEstadoSidebar(contraido);

                // Mantener el estado al navegar entre módulos.
                localStorage.setItem(
                    'cinetecSidebar',
                    contraido ? 'cerrado' : 'abierto'
                );
            }


            // =====================================================
            // INICIALIZAR EL PANEL ADMINISTRATIVO
            // =====================================================

            document.addEventListener('DOMContentLoaded', function () {

                const estadoAnterior = sessionStorage.getItem('cinetecEnAdmin');

                if (estadoAnterior === 'si') {

                    // Conservar el estado al cambiar entre CRUD.
                    const estado = localStorage.getItem('cinetecSidebar');

                    aplicarEstadoSidebar(estado === 'cerrado');

                } else {

                    // Al ingresar al panel, abrir el menú.
                    aplicarEstadoSidebar(false);

                    localStorage.setItem('cinetecSidebar', 'abierto');
                }

                sessionStorage.setItem('cinetecEnAdmin', 'si');

            });

        </script>

</body>
</html>
