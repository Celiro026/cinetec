
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de películas</title>
</head>
<body>

    <h1>Administración de películas</h1>

    <!-- Mensaje de confirmación -->
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <!-- Botón para registrar una película -->
    <a href="{{ route('admin.peliculas.create') }}">
        Registrar película
    </a>

    <hr>

    <h2>Películas registradas</h2>

    <!-- Formulario de búsqueda -->
    <form action="{{ route('admin.peliculas.index') }}" method="GET">
        <input
            type="search"
            name="buscar"
            placeholder="Buscar película..."
            value="{{ request('buscar') }}" //recupera el valor de búsqueda actual para mantenerlo en el campo de búsqueda
        >

        <button type="submit">Buscar</button>
    </form>

    <!-- Cantidad de películas -->
    <p>{{ $peliculas->total() }} películas encontradas.</p> 

    <!-- Tabla de películas -->
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Título</th>-
                <th>Género</th>
                <th>Duración</th>
                <th>Director</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($peliculas as $pelicula)
                <tr>
                    <td>{{ $pelicula->titulo }}</td>
                    <td>{{ $pelicula->genero }}</td>
                    <td>{{ $pelicula->duracion }} min</td>
                    <td>{{ $pelicula->director }}</td>

                    <td>
    {{ ucfirst($pelicula->estado) }}
</td>

                    <td>
                        <a href="{{ route('admin.peliculas.show', $pelicula) }}">
                            Ver
                        </a>

                        <a href="{{ route('admin.peliculas.edit', $pelicula) }}">
                            Editar
                        </a>

                        <!-- Desactivar solamente si está activo -->
                        @if ($pelicula->estado == 'activa')
                            <form
                                action="{{ route('admin.peliculas.destroy', $pelicula) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Desactivar
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6">
                        No se encontraron películas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Enlaces de paginación -->
    <div>
        {{ $peliculas->links() }} 
    </div>

</body>
</html>