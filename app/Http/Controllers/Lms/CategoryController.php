<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Lms\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Category::with('children')->whereNull('parent_id')->where('is_active', true)->get());
    }

    public function show(Category $category): JsonResponse
    {
        return response()->json($category->load(['parent', 'children', 'courses']));
    }

    public function store(Request $request): JsonResponse
    {
        $this->ensureLmsAdmin($request);
        $data = $request->validate([
            'parent_id' => 'nullable|exists:lms_categories,id',
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:160|unique:lms_categories,slug',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        return response()->json(Category::create($data), 201);
    }

    public function update(Request $request, Category $category): JsonResponse
    {
        $this->ensureLmsAdmin($request);
        $data = $request->validate([
            'parent_id' => 'nullable|exists:lms_categories,id',
            'name' => 'sometimes|required|string|max:120',
            'slug' => 'sometimes|string|max:160|unique:lms_categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);
        $category->update($data);
        return response()->json($category->fresh());
    }

    public function destroy(Request $request, Category $category): JsonResponse
    {
        $this->ensureLmsAdmin($request);
        $category->delete();
        return response()->json(['message' => 'Category deleted']);
    }

    private function ensureLmsAdmin(Request $request): void
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403, 'LMS administration access required');
    }
}
