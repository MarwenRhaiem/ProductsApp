<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    // GET /api/categories (public)
    public function index()
    {
        return CategoryResource::collection(Category::all());
    }

    // GET /api/categories/{id} (public)
    public function show(Category $category)
    {
        return CategoryResource::make($category);
    }

    // POST /api/categories (protégé)
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return CategoryResource::make($category)->response()->setStatusCode(201);
    }

    // PUT /api/categories/{id} (protégé)
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return CategoryResource::make($category);
    }

    // DELETE /api/categories/{id} (protégé)
    public function destroy(Category $category)
    {
        // Bonus: Empêcher la suppression si la catégorie a des produits
        if ($category->products()->exists()) {
            return response()->json([
                'message' => 'Cannot delete category with associated products.',
                'code' => 'products_exist'
            ], 409); // 409 Conflict
        }

        $category->delete();
        return response()->json(null, 204);
    }
}
