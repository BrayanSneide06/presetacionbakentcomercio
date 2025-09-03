<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    /**
     * Muestra una lista de productos, con inclusión de relaciones dinámicas (?included=...)
     */
    public function index()
    {
        $productos = Product::included() 
        ->filter()
        ->getOrPaginate();;

        return response()->json([
            'status' => 'ok',
            'message' => 'Listado de productos',
            'data' => $productos,
        ]);
    }
   
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'stock' => 'nullable|integer',
        'category_id' => 'required|exists:categories,id',
        'store_id' => 'required|exists:stores,id',
        'offer' => 'nullable|boolean',
    ]);

    $validated['user_id'] = $request->user()->id;

    $product = Product::create($validated);

    return response()->json([
        'status' => 'ok',
        'message' => 'Producto creado exitosamente',
        'data' => $product
    ]);
}

public function destroy($id)
{
    try {
        $product = Product::findOrFail($id); // Buscar el producto
        $product->delete(); // Eliminarlo
        return response()->json(['message' => 'Producto eliminado exitosamente'], 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error al eliminar el producto',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function update(Request $request, $id)
{
    try {
        $product = Product::findOrFail($id);

        // Validación
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer',
            'category_id' => 'required|exists:categories,id',
            'store_id' => 'required|exists:stores,id',
            'offer' => 'nullable|boolean',
        ]);

        // Asignar datos al producto
        $product->update($validated);

        return response()->json([
            'status' => 'ok',
            'message' => 'Producto actualizado correctamente',
            'data' => $product
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Error al actualizar producto',
            'error' => $e->getMessage()
        ], 500);
    }
}


    /**
     * Aquí puedes agregar más métodos si deseas (store, show, update, destroy)
     */
}

