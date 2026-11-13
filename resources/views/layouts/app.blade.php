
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
    <header class="bg-[#102A36] text-white px-6 py-4 flex items-center justify-between">

        <div class="flex items-center gap-4">
            <button onclick="toggleSidebar()"
                    class="text-2xl hover:text-[#F28C45]"
                    title="Contraer o expandir menú">
                ☰
            </button>

            <h1 class="text-xl font-bold">
                CineTec | Administración
            </h1>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="bg-[#F28C45] hover:bg-[#E67832] px-4 py-2 rounded-lg">
                Cerrar sesión
            </button>
        </form>

    </header>

    <!-- Contenido principal -->
    <div class="flex min-h-[calc(100vh-64px)]">

        <!-- Barra lateral -->
        <aside id="adminSidebar"
               class="bg-[#183B49] text-white w-64 shrink-0 transition-all duration-300 overflow-hidden">

            <nav class="p-4 space-y-3">

                <p class="sidebar-label text-gray-300 text-xs uppercase mb-4">
                    Menú principal
                </p>

                <!-- Películas -->
                <a href="{{ route('admin.peliculas.index') }}"
                   title="Películas"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">
                    <span class="text-xl">🎬</span>
                    <span class="sidebar-label">Películas</span>
                </a>

                <!-- Confitería -->
                <a href="{{ route('admin.productos-confiteria.index') }}"
                   title="Confitería"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#214653] transition">
                    <span class="text-xl">🍿</span>
                    <span class="sidebar-label">Confitería</span>
                </a>

            </nav>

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
