<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos de confitería</title>
</head>
<body>

    <h1>Administración de productos de confitería</h1>

    <!-- Botón para registrar un producto -->
    <a href="{{ route('admin.productos-confiteria.create') }}">
        Registrar producto
    </a>

    <!-- Formulario para buscar productos -->
    <form action="{{ route('admin.productos-confiteria.index') }}" method="GET">
        <input
            type="text"
            name="buscar"
            placeholder="Buscar producto..."
            value="{{ request('buscar') }}"
        >
        <button type="submit">Buscar</button>
    </form>

    <!-- Tabla de productos -->
    <table border="1">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria }}</td>
                    <td>S/ {{ $producto->precio }}</td>
                    <td>
    {{ $producto->stock }}

    @if ($producto->stock == 0)
        <span style="color: red;">(Agotado)</span>
    @elseif ($producto->stock <= $producto->stock_minimo)
        <span style="color: orange;">(Stock bajo)</span>
    @endif
</td>
                    <td>{{ ucfirst($producto->estado) }}</td>
                    <td>
                        <a href="{{ route('admin.productos-confiteria.show', $producto) }}">
                            Ver
                        </a>

                        <a href="{{ route('admin.productos-confiteria.edit', $producto) }}">
                            Editar
                        </a>

                        @if ($producto->estado == 'activo')
                            <form action="{{ route('admin.productos-confiteria.destroy', $producto) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Desactivar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay productos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Paginación -->
    {{ $productos->links() }}

</body>
</html>
