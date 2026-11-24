<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Laboratorio 10: título dinámico con Blade --}}
    <title> ('title', 'Administración - CineTec')</title>

    {{-- Laboratorio 10: cargar Tailwind CSS mediante Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F6F4EF]">

    <!-- Encabezado administrativo -->
    <header class="bg-[#102A36] text-white px-6 py-4 flex items-center gap-5">

        <!-- Botón para contraer o expandir el menú -->
        <button type="button"
            onclick="toggleSidebar()"
            class="text-2xl hover:text-[#F28C45]"
            title="Contraer o expandir menú">
            ☰
        </button>

        <h1 class="text-xl font-bold">
            CineTec | Administración
        </h1>

    </header>

    <!-- Contenedor general -->
    <div class="flex min-h-[calc(100vh-64px)]">

        <!-- Menú lateral administrativo -->
        <aside id="adminSidebar"
            class="bg-[#102A36] text-white w-64 shrink-0 flex flex-col transition-all duration-300 overflow-hidden">

            <nav class="p-6 space-y-3">

                <p class="sidebar-label text-gray-300 text-xs uppercase mb-4">
                    Menú principal
                </p>

                <!-- PELÍCULAS -->
                <a href="{{ route('admin.peliculas.index') }}"
                    title="Películas"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">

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
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">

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
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">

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
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">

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
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">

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

            <!-- CERRAR SESIÓN -->
            <div class="mt-auto p-6 border-t border-[#214653]">

                <form method="POST" action="{{ route('logout') }}">

                    {{-- Protección CSRF --}}
                    @csrf

                    <button type="submit"
                        title="Cerrar sesión"
                        class="w-full flex items-center gap-3 p-3 rounded-lg text-red-300 hover:bg-[#214653] transition">

                        <svg class="w-6 h-6 shrink-0"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path d="M10 17l5-5-5-5" />
                            <path d="M15 12H3" />
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                        </svg>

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

    <!-- Función existente para contraer y expandir el menú -->
    <script>
        function toggleSidebar() {

            const sidebar = document.getElementById('adminSidebar');
            const labels = document.querySelectorAll('.sidebar-label');

            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('w-20');

            labels.forEach(label => {
                label.classList.toggle('hidden');
            });
        }
    </script>

</body>

</html>