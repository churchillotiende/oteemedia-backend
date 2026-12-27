<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Lms\Course;
use App\Models\Lms\Module;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(Course $course): JsonResponse
    {
        return response()->json($course->modules()->with('lessons')->get());
    }

    public function show(Module $module): JsonResponse
    {
        return response()->json($module->load(['course', 'lessons']));
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $this->ensureEditor($request);
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'description' => 'nullable|string',
            'sort_order' => 'sometimes|integer|min:0',
        ]);
        return response()->json($course->modules()->create($data), 201);
    }

    public function update(Request $request, Module $module): JsonResponse
    {
        $this->ensureEditor($request);
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:180',
            'description' => 'nullable|string',
            'sort_order' => 'sometimes|integer|min:0',
        ]);
        $module->update($data);
        return response()->json($module->fresh());
    }

    public function destroy(Request $request, Module $module): JsonResponse
    {
        $this->ensureEditor($request);
        $module->delete();
        return response()->json(['message' => 'Module deleted']);
    }

    private function ensureEditor(Request $request): void
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin', 'instructor']), 403);
    }
}
