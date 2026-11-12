
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Título de la página --}}
    <title>CineTec</title>

    {{-- Cargar Tailwind CSS y JavaScript con Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-900">

    {{-- Aquí se mostrará el contenido de cada vista --}}
    {{ $slot }}

</body>
</html>
