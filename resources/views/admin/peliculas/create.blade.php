<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar película</title>
</head>
<body>

    <h1>Registrar nueva película</h1>

    <!-- Formulario de registro -->
    <form action="{{ route('admin.peliculas.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf   

        <label>Título:</label>
        <input type="text" name="titulo" value="{{ old('titulo') }}" required>
        <br><br>

        <label>Sinopsis:</label>
        <textarea name="sinopsis">{{ old('sinopsis') }}</textarea>
        <br><br>

        <label>Género:</label>
        <input type="text" name="genero" value="{{ old('genero') }}" required>
        <br><br>

        <label>Duración (minutos):</label>
        <input type="number" name="duracion" value="{{ old('duracion') }}" min="1" required>
        <br><br>

        <label>Director:</label>
        <input type="text" name="director" value="{{ old('director') }}" required>
        <br><br>

        <label>Clasificación:</label>
        <input type="text" name="clasificacion" value="{{ old('clasificacion') }}" required>
        <br><br>

        <label>Idioma:</label>
        <input type="text" name="idioma" value="{{ old('idioma') }}" required>
        <br><br>

        <label>Modalidad:</label>
<select name="modalidad" required>
    <option value="doblada">Doblada</option>
    <option value="subtitulada">Subtitulada</option>
</select>
<br><br>

        <label>Fecha de estreno:</label>
        <input type="date" name="fecha_estreno" value="{{ old('fecha_estreno') }}">
        <br><br>

        <label>Imagen del póster:</label>
        <input type="file" name="imagen_poster" accept="image/*">
        <br><br>

        <label>Estado:</label>
<select name="estado" required>
    <option value="activa">Activa</option>
    <option value="inactiva">Inactiva</option>
</select>
<br><br>

        <button type="submit">Guardar película</button>

        <a href="{{ route('admin.peliculas.index') }}">
            Cancelar
        </a>

    </form>

</body>
</html>