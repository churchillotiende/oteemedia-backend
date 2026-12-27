<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Lms\Lesson;
use App\Models\Lms\LessonProgress;
use App\Models\Lms\Module;
use App\Services\Lms\AccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Module $module): JsonResponse
    {
        return response()->json($module->lessons()->with('resources')->get());
    }

    public function show(Request $request, Lesson $lesson, AccessService $access): JsonResponse
    {
        $course = $lesson->module->course;
        abort_unless($lesson->is_published && (! $lesson->publish_at || $lesson->publish_at->isPast()), 404);
        if (! $lesson->is_free_preview && (! $request->user() || ! $access->canAccessCourse($request->user(), $course))) {
            abort(403, 'A successful payment or active subscription is required');
        }

        if ($request->user()) {
            LessonProgress::firstOrCreate(
                ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id],
                ['started_at' => now()] 
            );
        }
        return response()->json($lesson->load(['module.course', 'resources', 'quiz']));
    }

    public function store(Request $request, Module $module): JsonResponse
    {
        $this->ensureEditor($request);
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'type' => 'required|in:video,article,quiz,coding_exercise,assignment',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:2048',
            'video_provider' => 'nullable|string|max:50',
            'video_asset_id' => 'nullable|string|max:255',
            'duration_seconds' => 'nullable|integer|min:0',
            'is_free_preview' => 'sometimes|boolean',
            'publish_at' => 'nullable|date',
            'is_published' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
        ]);
        $lesson = $module->lessons()->create($data);
        return response()->json($lesson, 201);
    }

    public function update(Request $request, Lesson $lesson): JsonResponse
    {
        $this->ensureEditor($request);
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:180',
            'type' => 'sometimes|required|in:video,article,quiz,coding_exercise,assignment',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:2048',
            'video_provider' => 'nullable|string|max:50',
            'video_asset_id' => 'nullable|string|max:255',
            'duration_seconds' => 'nullable|integer|min:0',
            'is_free_preview' => 'sometimes|boolean',
            'publish_at' => 'nullable|date',
            'is_published' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
        ]);
        $lesson->update($data);
        return response()->json($lesson->fresh());
    }

    public function complete(Request $request, Lesson $lesson): JsonResponse
    {
        $access = app(AccessService::class);
        if (! $access->canAccessCourse($request->user(), $lesson->module->course)) {
            abort(403, 'Payment or active subscription required');
        }
        $progress = LessonProgress::updateOrCreate(
            ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id],
            ['started_at' => now(), 'completed_at' => now()] 
        );
        return response()->json($progress);
    }

    public function destroy(Request $request, Lesson $lesson): JsonResponse
    {
        $this->ensureEditor($request);
        $lesson->delete();
        return response()->json(['message' => 'Lesson deleted']);
    }

    private function ensureEditor(Request $request): void
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin', 'instructor']), 403, 'Lesson editing access required');
    }
}
