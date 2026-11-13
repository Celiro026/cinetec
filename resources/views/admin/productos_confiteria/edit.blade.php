<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
</head>
<body>

    <h1>Editar producto de confitería</h1>

    <form action="{{ route('admin.productos-confiteria.update', $producto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $producto->nombre }}" required>
        <br><br>

        <label>Categoría:</label>
        <input type="text" name="categoria" value="{{ $producto->categoria }}" required>
        <br><br>

        <label>Precio:</label>
        <input type="number" name="precio" step="0.01" min="0" value="{{ $producto->precio }}" required>
        <br><br>

        <label>Stock:</label>
        <input type="number" name="stock" min="0" value="{{ $producto->stock }}" required>
        <br><br>

        <label>Stock mínimo:</label>
        <input type="number" name="stock_minimo" min="0" value="{{ $producto->stock_minimo }}" required>
        <br><br>

        <label>Imagen actual:</label>

        @if ($producto->imagen)
            <br>
            <img src="{{ asset('storage/' . $producto->imagen) }}" width="120" alt="Imagen del producto">
        @else
            <p>No hay imagen registrada.</p>
        @endif

        <br>

        <label>Nueva imagen:</label>
        <input type="file" name="imagen" accept="image/*">
        <br><br>

        <label>Estado:</label>
        <select name="estado" required>
            <option value="activo" {{ $producto->estado == 'activo' ? 'selected' : '' }}>
                Activo
            </option>

            <option value="inactivo" {{ $producto->estado == 'inactivo' ? 'selected' : '' }}>
                Inactivo
            </option>
        </select>
        <br><br>

        <button type="submit">Actualizar producto</button>

        <a href="{{ route('admin.productos-confiteria.index') }}">Cancelar</a>

    </form>

</body>
</html>
