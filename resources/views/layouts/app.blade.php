
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CineTec - Más que cine')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-[#F6F4EF]">

    {{-- Cabecera compartida --}}
    @include('components.header')

    {{-- Contenido particular de cada página --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Pie de página compartido --}}
    @include('components.footer')

</body>
</html>
