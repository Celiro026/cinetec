<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductoConfiteria;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductoConfiteriaController extends Controller
{
    // Listar y buscar productos
    public function index(Request $request): View
    {
        $buscar = $request->input('buscar', '');

        $productos = ProductoConfiteria::where('nombre', 'like', "%{$buscar}%")
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.productos_confiteria.index', compact('productos'));
    }

    // Mostrar el formulario para registrar un producto
    public function create(): View
    {
        $producto = new ProductoConfiteria();

        return view('admin.productos_confiteria.create', compact('producto'));
    }

    // Guardar un nuevo producto
    public function store(Request $request): RedirectResponse
    {
        // Validar los datos del formulario
        // CORRECCIÓN: Categoría restringida a lista fija, precio mayor a 0 y stock mínimo válido
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|in:Canchita,Bebidas,Combos,Dulces,Snacks',
            'precio' => 'required|numeric|gt:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0|lte:stock',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'estado' => 'required|in:activo,inactivo',
        ]);

        // Guardar la imagen si se ha seleccionado una
        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('productos_confiteria', 'public');
        }
        // Si el stock llega a cero, el producto queda inactivo
        if ($datos['stock'] == 0) {
            $datos['estado'] = 'inactivo';
        }

        // Guardar el producto
        ProductoConfiteria::create($datos);
        return redirect()
            ->route('admin.productos-confiteria.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    // Mostrar los detalles de un producto
    public function show(ProductoConfiteria $productos_confiteria): View
    {
        return view('admin.productos_confiteria.show', [
            'producto' => $productos_confiteria
        ]);
    }

    // Mostrar el formulario para editar un producto
    public function edit(ProductoConfiteria $productos_confiteria): View
    {
        return view('admin.productos_confiteria.edit', [
            'producto' => $productos_confiteria
        ]);
    }

    // Actualizar un producto existente
    public function update(Request $request, ProductoConfiteria $productos_confiteria): RedirectResponse
    {
        // Validar los datos del formulario
        // CORRECCIÓN: Categoría restringida a lista fija, precio mayor a 0 y stock mínimo válido
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|in:Canchita,Bebidas,Combos,Dulces,Snacks',
            'precio' => 'required|numeric|gt:0',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0|lte:stock',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'estado' => 'required|in:activo,inactivo',
        ]);

        // Verificar si se seleccionó una nueva imagen
        if ($request->hasFile('imagen')) {

            // Eliminar la imagen anterior si existe
            if ($productos_confiteria->imagen) {
                Storage::disk('public')->delete($productos_confiteria->imagen);
            }

            // Guardar la nueva imagen
            $datos['imagen'] = $request->file('imagen')->store('productos_confiteria', 'public');
        } else {
            // Mantener la imagen anterior
            unset($datos['imagen']);
        }

        // Si el stock llega a cero, el producto queda inactivo
        if ($datos['stock'] == 0) {
            $datos['estado'] = 'inactivo';
        }

        // Actualizar los datos del producto
        $productos_confiteria->update($datos);

        return redirect()
            ->route('admin.productos-confiteria.index')
            ->with('success', 'Producto actualizado correctamente.');
    }
    // Desactivar un producto
    public function destroy(ProductoConfiteria $productos_confiteria): RedirectResponse
    {
        // Cambiar el estado del producto a inactivo
        $productos_confiteria->update([
            'estado' => 'inactivo'
        ]);

        return redirect()
            ->route('admin.productos-confiteria.index')
            ->with('success', 'Producto desactivado correctamente.');
    }
}
