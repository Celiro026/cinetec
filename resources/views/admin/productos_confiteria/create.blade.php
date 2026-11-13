<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar producto</title>
</head>
<body>

    <h1>Registrar producto de confitería</h1>

    <form action="{{ route('admin.productos-confiteria.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Categoría:</label>
        <input type="text" name="categoria" required>
        <br><br>

        <label>Precio:</label>
        <input type="number" name="precio" step="0.01" min="0" required>
        <br><br>

        <label>Stock:</label>
        <input type="number" name="stock" min="0" value="100" required>
        <br><br>

        <label>Stock mínimo:</label>
        <input type="number" name="stock_minimo" min="0" value="10" required>
        <br><br>

        <label>Imagen:</label>
        <input type="file" name="imagen" accept="image/*">
        <br><br>

        <label>Estado:</label>
        <select name="estado" required>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
        </select>
        <br><br>

        <button type="submit">Guardar producto</button>

        <a href="{{ route('admin.productos-confiteria.index') }}">Cancelar</a>
    </form>

</body>
</html>