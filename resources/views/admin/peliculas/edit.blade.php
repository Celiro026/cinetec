<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar película</title>
</head>
<body>

    <h1>Editar película</h1>

    <!-- Formulario de edición -->
    <form action="{{ route('admin.peliculas.update', $pelicula) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Título:</label>
        <input type="text" name="titulo"
               value="{{ old('titulo', $pelicula->titulo) }}" required>
        <br><br>

        <label>Sinopsis:</label>
        <textarea name="sinopsis">{{ old('sinopsis', $pelicula->sinopsis) }}</textarea>
        <br><br>

        <label>Género:</label>
        <input type="text" name="genero"
               value="{{ old('genero', $pelicula->genero) }}" required>
        <br><br>

        <label>Duración:</label>
        <input type="number" name="duracion"
               value="{{ old('duracion', $pelicula->duracion) }}" min="1" required>
        <br><br>

        <label>Director:</label>
        <input type="text" name="director"
               value="{{ old('director', $pelicula->director) }}" required>
        <br><br>

        <label>Clasificación:</label>
        <input type="text" name="clasificacion"
               value="{{ old('clasificacion', $pelicula->clasificacion) }}" required>
        <br><br>

        <label>Idioma:</label>
        <input type="text" name="idioma"
               value="{{ old('idioma', $pelicula->idioma) }}" required>
        <br><br>

        <label>Modalidad:</label>
<select name="modalidad" required>
    <option value="doblada" {{ old('modalidad', $pelicula->modalidad) == 'doblada' ? 'selected' : '' }}>
        Doblada
    </option>
    <option value="subtitulada" {{ old('modalidad', $pelicula->modalidad) == 'subtitulada' ? 'selected' : '' }}>
        Subtitulada
    </option>
</select>
<br><br>

       <label>Fecha de estreno:</label>
<input type="date" name="fecha_estreno"
       value="{{ old('fecha_estreno', $pelicula->fecha_estreno?->format('Y-m-d')) }}">
<br><br>

        <label>Imagen del póster:</label>
        <input type="file" name="imagen_poster" accept="image/*">
        <br><br>

        <label>Estado:</label>
<select name="estado" required>
    <option value="activa" {{ old('estado', $pelicula->estado) == 'activa' ? 'selected' : '' }}>
        Activa
    </option>
    <option value="inactiva" {{ old('estado', $pelicula->estado) == 'inactiva' ? 'selected' : '' }}>
        Inactiva
    </option>
</select>
<br><br>

        <button type="submit">Actualizar película</button>

        <a href="{{ route('admin.peliculas.index') }}">
            Cancelar
        </a>

    </form>

</body>
</html>