<?php

namespace App\Http\Controllers\Api;

use App\Events\ModuleEvent;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Category::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255'
        ]);

        $category = Category::create($validated);

        broadcast(new ModuleEvent($category->tenant_id, 'categories', 'created', $category->toArray()))->toOthers();

        return response()->json($category, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return response()->json($category);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:255'
        ]);

        $category->update($validated);

        broadcast(new ModuleEvent($category->tenant_id, 'categories', 'updated', $category->toArray()))->toOthers();

        return response()->json($category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $payload = $category->toArray();
        $tenantId = $category->tenant_id;

        $category->delete();

        broadcast(new ModuleEvent($tenantId, 'categories', 'deleted', $payload))->toOthers();

        return response()->json(null, 204);
    }
}
