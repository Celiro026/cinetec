<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sala;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalaController extends Controller
{
    // 1. Listar y buscar salas
    public function index(Request $request): View
    {
        $buscar = $request->input('buscar', '');

        $salas = Sala::withCount('funciones')
            ->where(function ($query) use ($buscar) {
                $query->where('nombre_sala', 'like', "%{$buscar}%")
                    ->orWhere('tipo_sala', 'like', "%{$buscar}%");
            })
            ->orderBy('nombre_sala')
            ->paginate(10)
            ->withQueryString();

        return view('admin.salas.index', compact('salas'));
    }

    // 2. Mostrar formulario de registro
    public function create(): View
    {
        $sala = new Sala([
            'tipo_sala' => '2D',
            'filas'     => 5,
            'columnas'  => 8,
            'estado'    => 'activa',
        ]);

        return view('admin.salas.create', compact('sala'));
    }

    // 3. Registrar sala
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $bloqueados = json_decode($request->input('asientos_bloqueados', '[]'), true) ?? [];

        $datos['asientos_bloqueados'] = $bloqueados;
        $datos['capacidad'] = ($datos['filas'] * $datos['columnas']) - count($bloqueados);

        Sala::create($datos);

        return redirect()->route('admin.salas.index')
            ->with('success', 'Sala registrada correctamente.');
    }

    // 4. Mostrar detalles y mapa de asientos
    public function show(Sala $sala): View
    {
        $sala->loadCount('funciones');

        return view('admin.salas.show', compact('sala'));
    }

    // 5. Mostrar formulario de edición
    public function edit(Sala $sala): View
    {
        return view('admin.salas.edit', compact('sala'));
    }

    // 6. Actualizar sala
    public function update(Request $request, Sala $sala): RedirectResponse
    {
        $datos = $this->validar($request, $sala);
        $bloqueados = json_decode($request->input('asientos_bloqueados', '[]'), true) ?? [];

        $datos['asientos_bloqueados'] = $bloqueados;
        $datos['capacidad'] = ($datos['filas'] * $datos['columnas']) - count($bloqueados);

        $sala->update($datos);

        return redirect()->route('admin.salas.index')
            ->with('success', 'Sala actualizada correctamente.');
    }

    // 7. Desactivar sala (eliminación lógica)
    public function destroy(Sala $sala): RedirectResponse
    {
        $sala->update(['estado' => 'inactiva']);

        return redirect()->route('admin.salas.index')
            ->with('success', "La sala «{$sala->nombre_sala}» fue desactivada.");
    }

    // Extra: Reactivar sala
    public function activar(Sala $sala): RedirectResponse
    {
        $sala->update(['estado' => 'activa']);

        return redirect()->route('admin.salas.index')
            ->with('success', "La sala «{$sala->nombre_sala}» fue activada nuevamente.");
    }

    // Auxiliar: Validar los datos del formulario
    private function validar(Request $request, ?Sala $sala = null): array
    {
        return $request->validate([
            'nombre_sala' => [
                'required',
                'string',
                'max:100',
                Rule::unique('salas', 'nombre_sala')->ignore($sala),
            ],
            'tipo_sala' => ['required', Rule::in(['2D', '3D', 'VIP'])],
            'filas'     => ['required', 'integer', 'min:1', 'max:6'],
            'columnas'  => ['required', 'integer', 'min:1', 'max:8'],
            'estado'    => ['required', 'in:activa,inactiva'],
        ]);
    }
}
