
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Administración - CineTec')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F6F4EF]">

    <!-- Encabezado -->
    <header class="bg-[#102A36] text-white px-6 py-4 flex items-center gap-5">

        <button onclick="toggleSidebar()"
                class="text-2xl hover:text-[#F28C45]"
                title="Contraer o expandir menú">
            ☰
        </button>

        <h1 class="text-xl font-bold">
            CineTec | Administración
        </h1>

    </header>

    <!-- Contenido principal -->
    <div class="flex min-h-[calc(100vh-64px)]">

        <!-- Barra lateral -->
        <aside id="adminSidebar"
               class="bg-[#102A36] text-white w-64 shrink-0 flex flex-col transition-all duration-300 overflow-hidden">

            <nav class="p-6 space-y-3">

                <p class="sidebar-label text-gray-300 text-xs uppercase mb-4">
                    Menú principal
                </p>

                <!-- Películas -->
                <a href="{{ route('admin.peliculas.index') }}"
                   title="Películas"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">

                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M7 4v16M17 4v16M3 9h4M17 9h4M3 15h4M17 15h4"/>
                    </svg>

                    <span class="sidebar-label">Películas</span>
                </a>

                <!-- Confitería -->
                <a href="{{ route('admin.productos-confiteria.index') }}"
                   title="Confitería"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">

                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M4 9h16l-2 11H6L4 9Z"/>
                        <path d="M8 9c0-3 2-5 4-5s4 2 4 5"/>
                    </svg>

                    <span class="sidebar-label">Confitería</span>
                </a>

            </nav>

            <!-- Cerrar sesión -->
            <div class="mt-auto p-6 border-t border-[#214653]">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            title="Cerrar sesión"
                            class="w-full flex items-center gap-3 p-3 rounded-lg text-red-300 hover:bg-[#214653] transition">

                        <svg class="w-6 h-6 shrink-0" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             viewBox="0 0 24 24">
                            <path d="M10 17l5-5-5-5"/>
                            <path d="M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>

                        <span class="sidebar-label whitespace-nowrap">
                            Cerrar sesión
                        </span>

                    </button>
                </form>

            </div>

        </aside>

        <!-- Área donde aparecerán los CRUD -->
        <main class="flex-1 min-w-0 p-6 md:p-8">
            @yield('content')
        </main>

    </div>

    <!-- Función para contraer y expandir el menú -->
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
