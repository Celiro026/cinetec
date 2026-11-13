<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del producto</title>
</head>
<body>

    <h1>Detalle del producto de confitería</h1>

    <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>

    <p><strong>Categoría:</strong> {{ $producto->categoria }}</p>

    <p><strong>Precio:</strong> S/ {{ $producto->precio }}</p>

    <p><strong>Stock:</strong> {{ $producto->stock }}</p>

    <p><strong>Stock mínimo:</strong> {{ $producto->stock_minimo }}</p>

    <p><strong>Estado:</strong> {{ ucfirst($producto->estado) }}</p>

    <p><strong>Imagen:</strong></p>

    @if ($producto->imagen)
        <img
            src="{{ asset('storage/' . $producto->imagen) }}"
            width="200"
            alt="Imagen del producto"
        >
    @else
        <p>No hay imagen registrada.</p>
    @endif

    <br><br>

    <a href="{{ route('admin.productos-confiteria.edit', $producto) }}">
        Editar producto
    </a>

    <br><br>

    <a href="{{ route('admin.productos-confiteria.index') }}">
        Volver al listado
    </a>

</body>
</html>
