<?php

namespace App\Http\Controllers;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products (public)
    public function index(Request $request)
    {
        // 1. Définir la pagination par défaut
        $perPage = $request->input('per_page', 10);

        // 2. Commencer la requête
        $query = Product::query()->with('category');

        // 3. Filtrage par 'category_id'
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // 4. Filtrage par 'q' (recherche par nom)
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->input('q') . '%');
        }

        // 5. Appliquer la pagination
        $products = $query->paginate($perPage);

        // 6. Retourner la collection de resources
        return ProductResource::collection($products);
    }

    // GET /api/products/{id} (public)
    public function show(Product $product)
    {
        return ProductResource::make($product->load('category'));
    }

    // POST /api/products (protégé)
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        return ProductResource::make($product->load('category'))->response()->setStatusCode(201);
    }

    // PUT /api/products/{id} (protégé)
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return ProductResource::make($product->load('category'));
    }

    // DELETE /api/products/{id} (protégé)
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, 204);
    }
}
