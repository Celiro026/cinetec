<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Pelicula;
use Illuminate\Http\RedirectResponse;//respuesta de redireccionamiento
use Illuminate\Http\Request;//datos enviados por el usuario
use Illuminate\Support\Facades\Storage;//poster
use Illuminate\Validation\Rule;//reglas de validación
use Illuminate\View\View;

class PeliculaController extends Controller
{
       // Mostrar y buscar películas
    public function index(Request $request): View //Recibe los datos de búsqueda y filtros.
    {
        $buscar = $request->input('buscar', '');
        $estado = $request->input('estado');
        $peliculas = Pelicula::where('titulo', 'like', "%{$buscar}%")
            ->when($estado, function ($consulta, $estado) {
                $consulta->where('estado', $estado);
            })
            ->orderBy('titulo')
            ->paginate(10)
            ->withQueryString();//Conserva los filtros al cambiar de página.

        return view('admin.peliculas.index', compact('peliculas'));
    }

    // Mostrar formulario de registro
    public function create(): View
    {
        $pelicula = new Pelicula(['estado' => 'activa']);

        return view('admin.peliculas.create', compact('pelicula'));
    }

    // Registrar película
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        if ($request->hasFile('imagen_poster')) { //comprueba
            $datos['imagen_poster'] = $request->file('imagen_poster') //obtiene
                ->store('posters', 'public'); //guarda
        }

        Pelicula::create($datos);

        return redirect()->route('admin.peliculas.index') //Redirige al listado de películas.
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

        if ($request->hasFile('imagen_poster')) {
            if ($pelicula->imagen_poster) {
                Storage::disk('public')->delete($pelicula->imagen_poster);
            }
            $datos['imagen_poster'] = $request->file('imagen_poster')//obtiene
                ->store('posters', 'public');//guarde
        } else {
            // Sin archivo nuevo: se conserva el póster actual
            unset($datos['imagen_poster']);
        }

        $pelicula->update($datos);

        return redirect()->route('admin.peliculas.index')
            ->with('success', 'Película actualizada correctamente.');
    }

    // Desactivar película (eliminación lógica)
public function destroy(Pelicula $pelicula): RedirectResponse
{
    $pelicula->update(['estado' => 'inactiva']);

    return redirect()->route('admin.peliculas.index')
        ->with('success', "La película «{$pelicula->titulo}» fue desactivada.");
}

    // Validar los datos del formulario store y update
    private function validar(Request $request, ?Pelicula $pelicula = null): array
    {
        return $request->validate([
            'titulo' => ['required','string','max:150',
                Rule::unique('peliculas', 'titulo')->ignore($pelicula),
            ],
            'sinopsis'      => ['nullable', 'string', 'max:1000'],
            'genero'        => ['required',
                Rule::in(['Acción', 'Animación', 'Aventura', 'Ciencia Ficción', 'Comedia', 'Drama', 'Fantasía', 'Musical', 'Romance', 'Suspenso', 'Terror']),
            ],
            'duracion'      => ['required', 'integer', 'min:1', 'max:600'],
            'director'      => ['required', 'string', 'max:100'],
            'clasificacion' => ['required',Rule::in(['APT', '+14', '+18']),],
            'idioma'        => ['required',
                Rule::in(['Español', 'Inglés', 'Japonés', 'Francés', 'Portugués', 'Coreano']),
            ],
            'modalidad'     => ['required',Rule::in(['doblada', 'subtitulada', 'original']),],
            'fecha_estreno' => ['nullable', 'date'],
            'imagen_poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'estado'        => ['required', 'in:activa,inactiva'],
        ]);
    }
}