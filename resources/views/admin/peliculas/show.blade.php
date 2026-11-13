<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de película</title>
</head>
<body>

    <h1>Detalles de la película</h1>

    <p><strong>Título:</strong> {{ $pelicula->titulo }}</p>

    <p><strong>Sinopsis:</strong> {{ $pelicula->sinopsis }}</p>

    <p><strong>Género:</strong> {{ $pelicula->genero }}</p>

    <p><strong>Duración:</strong> {{ $pelicula->duracion }} minutos</p>

    <p><strong>Director:</strong> {{ $pelicula->director }}</p>

    <p><strong>Clasificación:</strong> {{ $pelicula->clasificacion }}</p>

    <p><strong>Idioma:</strong> {{ $pelicula->idioma }}</p>

    <p><strong>Modalidad:</strong> {{ $pelicula->modalidad }}</p>

    <p><strong>Fecha de estreno:</strong> {{ $pelicula->fecha_estreno }}</p>

    <p><strong>Estado:</strong>
        {{ $pelicula->estado ? 'Activo' : 'Inactivo' }}
    </p>

    <!-- Mostrar el póster si existe -->
    @if ($pelicula->imagen_poster)
        <p><strong>Póster:</strong></p>

        <img src="{{ asset('storage/' . $pelicula->imagen_poster) }}"
             alt="Póster de {{ $pelicula->titulo }}"
             width="200">
    @endif

    <br><br>

    <a href="{{ route('admin.peliculas.index') }}">
        Volver al listado
    </a>               
    <a href="{{ route('admin.peliculas.edit', $pelicula) }}">
        Editar película
    </a>

</body>
</html>
