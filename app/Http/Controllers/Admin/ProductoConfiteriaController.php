<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductoConfiteria;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductoConfiteriaController extends Controller
{
    /**
     * Listar, buscar y filtrar productos de confitería.
     */
    public function index(Request $request): View
    {
        $buscar = $request->input('buscar', '');
        $categoria = $request->input('categoria', '');
        $estado = $request->input('estado', '');

        $productos = ProductoConfiteria::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where('nombre', 'like', "%{$buscar}%");
            })
            ->when($categoria, function ($query, $categoria) {
                $query->where('categoria', $categoria);
            })
            ->when($estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $categorias = ProductoConfiteria::CATEGORIAS;

        return view(
            'admin.productos_confiteria.index',
            compact('productos', 'categorias', 'buscar', 'categoria', 'estado')
        );
    }

    /**
     * Mostrar el formulario para registrar un producto.
     */
    public function create(): View
    {
        $producto = new ProductoConfiteria();
        $categorias = ProductoConfiteria::CATEGORIAS;

        return view(
            'admin.productos_confiteria.create',
            compact('producto', 'categorias')
        );
    }

    /**
     * Guardar un nuevo producto.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',

            'categoria' => [
                'required',
                'string',
                Rule::in(ProductoConfiteria::CATEGORIAS),
            ],

            'precio' => 'required|numeric|gt:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0|lte:stock',

            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'estado' => 'required|in:activo,inactivo',
        ]);

        // Guardar la imagen del producto.
        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')
                ->store('productos_confiteria', 'public');
        }

        // Si el stock llega a cero, el producto queda inactivo.
        if ($datos['stock'] == 0) {
            $datos['estado'] = 'inactivo';
        }

        // Registrar el producto.
        ProductoConfiteria::create($datos);

        return redirect()
            ->route('admin.productos-confiteria.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    /**
     * Mostrar los detalles de un producto.
     */
    public function show(
        ProductoConfiteria $productos_confiteria
    ): View {
        return view('admin.productos_confiteria.show', [
            'producto' => $productos_confiteria
        ]);
    }

    /**
     * Mostrar el formulario para editar un producto.
     */
    public function edit(
        ProductoConfiteria $productos_confiteria
    ): View {
        $categorias = ProductoConfiteria::CATEGORIAS;

        return view(
            'admin.productos_confiteria.edit',
            [
                'producto' => $productos_confiteria,
                'categorias' => $categorias,
            ]
        );
    }

    /**
     * Actualizar un producto existente.
     */
       public function update(
        Request $request,
        ProductoConfiteria $productos_confiteria
    ): RedirectResponse {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',

            'categoria' => [
                'required',
                'string',
                Rule::in(ProductoConfiteria::CATEGORIAS),
            ],

            'precio' => 'required|numeric|gt:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0|lte:stock',

            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'estado' => 'required|in:activo,inactivo',
        ]);

        // Guardar una nueva imagen si fue seleccionada.
        if ($request->hasFile('imagen')) {
            $imagenAnterior = $productos_confiteria->imagen;

            $datos['imagen'] = $request->file('imagen')
                ->store('productos_confiteria', 'public');

            // Eliminar la imagen anterior después de guardar la nueva.
            if ($imagenAnterior) {
                Storage::disk('public')->delete($imagenAnterior);
            }
        } else {
            // Conservar la imagen anterior.
            unset($datos['imagen']);
        }

        // Si el stock llega a cero, el producto queda inactivo.
        if ($datos['stock'] == 0) {
            $datos['estado'] = 'inactivo';
        }

        // Actualizar el producto.
        $productos_confiteria->update($datos);

        return redirect()
            ->route('admin.productos-confiteria.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Desactivar un producto sin eliminarlo de la base de datos.
     */
    public function destroy(
        ProductoConfiteria $productos_confiteria
    ): RedirectResponse {
        $productos_confiteria->update([
            'estado' => 'inactivo'
        ]);

        return redirect()
            ->route('admin.productos-confiteria.index')
            ->with('success', 'Producto desactivado correctamente.');
    }

    /**
     * Reactivar un producto de confitería.
     */
    public function activar(
        ProductoConfiteria $productos_confiteria
    ): RedirectResponse {
        // No permitir reactivar productos sin existencias.
        if ($productos_confiteria->stock <= 0) {
            return redirect()
                ->route('admin.productos-confiteria.index')
                ->with('error', 'No se puede reactivar un producto sin stock.');
        }

        $productos_confiteria->update([
            'estado' => 'activo'
        ]);

        return redirect()
            ->route('admin.productos-confiteria.index')
            ->with('success', 'Producto reactivado correctamente.');
    }
}