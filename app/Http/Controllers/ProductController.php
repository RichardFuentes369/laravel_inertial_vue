<?php

namespace App\Http\Controllers;

use App\Models\{
    Product,
    Category
};
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Products/Index', [
            'products' => Product::query()
                ->with('category') // Eager loading para evitar el problema de N+1 al mostrar el nombre de la categoría
                ->when($request->input('search'), function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(5)
                ->withQueryString(),
                
            'categories' => Category::all(), // Enviamos todas las categorías para los selects/filtros
            
            'filters' => $request->only(['search'])
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ], [
            'name.required' => 'El nombre del producto es obligatorio.',
            'category_id.required' => 'Debes seleccionar una categoría válida.',
            'category_id.exists' => 'La categoría seleccionada no existe en nuestros registros.',
            'price.numeric' => 'El precio debe ser un número válido.',
        ]);

        Product::create($data);
        return redirect()->back()->with('message', 'Producto creado!');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($data);
        return redirect()->back()->with('message', 'Producto actualizado!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('message', 'Producto eliminado!');
    }
}