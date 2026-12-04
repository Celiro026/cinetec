<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelicula;
use Illuminate\Http\RedirectResponse; // Respuesta de redireccionamiento
use Illuminate\Http\Request; // Datos enviados por el usuario
use Illuminate\Support\Facades\Storage; // Manejo de póster
use Illuminate\Validation\Rule; // Reglas de validación
use Illuminate\View\View;

class PeliculaController extends Controller
{
    // Mostrar y buscar películas
    public function index(Request $request): View
    {
        $buscar = $request->input('buscar', '');
        // Obtiene el texto de búsqueda.

        $estado = $request->input('estado');
        // Obtiene el estado seleccionado.

        $peliculas = Pelicula::where('titulo', 'like', "%{$buscar}%")
            // Busca películas por título.

            ->when($estado, function ($consulta, $estado) {
                $consulta->where('estado', $estado);
            })
            // Aplica el filtro si se seleccionó un estado.

            ->orderBy('titulo')
            // Ordena alfabéticamente.

            ->paginate(10)
            // Muestra 10 películas por página.

            ->withQueryString();
            // Conserva los filtros al cambiar de página.

        $peliculasBuscador = Pelicula::orderBy('titulo')->get();
        // Todas las películas para el buscador con imagen.

        return view('admin.peliculas.index', compact('peliculas', 'peliculasBuscador'));
    }

    // Mostrar formulario de registro
    public function create(): View
    {
        $pelicula = new Pelicula(['estado' => 'activa']);
        // Prepara una película nueva como activa.

        return view('admin.peliculas.create', compact('pelicula'));
    }

    // Registrar película
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        // Valida los datos recibidos.

        if ($request->hasFile('imagen_poster')) {
            // Comprueba si se seleccionó una imagen.

            $datos['imagen_poster'] = $request->file('imagen_poster')
                // Obtiene el archivo.
                ->store('posters', 'public'); // Guarda el póster.
        }

        Pelicula::create($datos);
        // Registra la película.

        return redirect()->route('admin.peliculas.index')
            // Regresa al listado.
            ->with('success', 'Película registrada correctamente.');
    }

    // Mostrar detalles
    public function show(Pelicula $pelicula): View
    {
        return view('admin.peliculas.show', compact('pelicula'));
    }

    // Mostrar formulario de edición
    public function edit(Pelicula $pelicula): View
    {
        return view('admin.peliculas.edit', compact('pelicula'));
    }

    // Actualizar película
    public function update(Request $request, Pelicula $pelicula): RedirectResponse
    {
        $datos = $this->validar($request, $pelicula);
        // Valida los datos de la película.

        if ($request->hasFile('imagen_poster')) {
            // Comprueba si hay un póster nuevo.

            if ($pelicula->imagen_poster) {
                Storage::disk('public')->delete($pelicula->imagen_poster);
                // Elimina el póster anterior.
            }

            $datos['imagen_poster'] = $request->file('imagen_poster')
                ->store('posters', 'public');
                // Guarda el nuevo póster.

        } else {
            // Sin imagen nueva, conserva la anterior.
            unset($datos['imagen_poster']);
        }

        $pelicula->update($datos);
        // Actualiza los datos de la película.

        return redirect()->route('admin.peliculas.index')
            ->with('success', 'Película actualizada correctamente.');
    }

    // Desactivar película (eliminación lógica)
    public function destroy(Pelicula $pelicula): RedirectResponse
    {
        $pelicula->update(['estado' => 'inactiva']);
        // Cambia el estado a inactiva, sin eliminar el registro.

        return redirect()->route('admin.peliculas.index')
            ->with('success', "La película «{$pelicula->titulo}» fue desactivada.");
    }

    // Validar los datos del formulario store y update
    private function validar(Request $request, ?Pelicula $pelicula = null): array
    {
        return $request->validate([
            // Comprueba que los datos cumplan las reglas.

            'titulo' => ['required','string','max:150',
                Rule::unique('peliculas', 'titulo')->ignore($pelicula),
                // Evita títulos duplicados; ignore permite editar el mismo título.
            ],

            'sinopsis'      => ['nullable', 'string', 'max:1000'],

            'genero'        => ['required',
                Rule::in(['Acción', 'Animación', 'Aventura', 'Ciencia Ficción', 'Comedia', 'Drama', 'Fantasía', 'Musical', 'Romance', 'Suspenso', 'Terror']),
                // Solo permite los géneros indicados.
            ],

            'duracion'      => ['required', 'integer', 'min:1', 'max:600'],
            // Exige un número entero entre 1 y 600.

            'director'      => ['required', 'string', 'max:100'],

            'clasificacion' => ['required',Rule::in(['APT', '+14', '+18']),],
            // Solo permite esas clasificaciones.

            'idioma'        => ['required',
                Rule::in(['Español', 'Inglés', 'Japonés', 'Francés', 'Portugués', 'Coreano']),
            ],

            'modalidad'     => ['required',Rule::in(['doblada', 'subtitulada', 'original']),],

            'fecha_estreno' => ['nullable', 'date'],

            'imagen_poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // Valida el formato y tamaño de la imagen.

            'estado'        => ['required', 'in:activa,inactiva'],
            // Solo permite activa o inactiva.
        ]);
    }
}