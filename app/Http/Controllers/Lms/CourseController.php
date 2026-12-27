<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Lms\Course;
use App\Services\Lms\AccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $courses = Course::with(['category', 'primaryInstructor.user'])
            ->where('status', 'published')
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));
        return response()->json($courses);
    }

    public function show(Request $request, Course $course, AccessService $access): JsonResponse
    {
        $course->load(['category', 'instructors.user', 'modules.lessons.resources', 'modules.lessons.quiz']);

        if ($course->status !== 'published' && ! $request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin', 'instructor'])) {
            abort(404);
        }

        $canAccess = $request->user() ? $access->canAccessCourse($request->user(), $course) : false;
        $payload = $course->only([
            'id', 'title', 'subtitle', 'slug', 'summary', 'description', 'learning_objectives',
            'requirements', 'target_audience', 'thumbnail_path', 'level', 'language',
            'estimated_duration_minutes', 'status', 'price', 'currency', 'is_featured',
        ]);
        $payload['category'] = $course->category;
        $payload['instructors'] = $course->instructors->map(fn ($instructor) => [
            'id' => $instructor->id,
            'headline' => $instructor->headline,
            'bio' => $instructor->bio,
            'avatar_path' => $instructor->avatar_path,
            'user' => $instructor->user?->only(['id', 'first_name', 'surname']),
        ]);
        $payload['sections'] = $course->modules->map(fn ($section) => [
            'id' => $section->id,
            'title' => $section->title,
            'description' => $section->description,
            'sort_order' => $section->sort_order,
            'lectures' => $section->lessons->map(function ($lesson) use ($canAccess) {
                $lecture = [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'type' => $lesson->type,
                    'duration_seconds' => $lesson->duration_seconds,
                    'is_free_preview' => $lesson->is_free_preview,
                    'is_published' => $lesson->is_published,
                    'sort_order' => $lesson->sort_order,
                    'resources' => $lesson->resources->map(fn ($resource) => $resource->only(['id', 'name', 'resource_type', 'file_size_bytes', 'sort_order'])),
                    'has_quiz' => $lesson->quiz !== null,
                ];

                if ($canAccess || $lesson->is_free_preview) {
                    $lecture['content'] = $lesson->content;
                    $lecture['video_url'] = $lesson->video_url;
                    $lecture['video_provider'] = $lesson->video_provider;
                    $lecture['video_asset_id'] = $lesson->video_asset_id;
                }

                return $lecture;
            }),
        ]);
        $payload['can_access'] = $canAccess;

        return response()->json($payload);
    }

    public function store(Request $request): JsonResponse
    {
        $this->ensureEditor($request);
        $data = $request->validate([
            'category_id' => 'required|exists:lms_categories,id',
            'primary_instructor_id' => 'nullable|exists:lms_instructors,id',
            'title' => 'required|string|max:180',
            'subtitle' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:200|unique:lms_courses,slug',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
            'learning_objectives' => 'nullable|array',
            'learning_objectives.*' => 'string|max:500',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|max:500',
            'target_audience' => 'nullable|array',
            'target_audience.*' => 'string|max:500',
            'thumbnail_path' => 'nullable|string|max:255',
            'welcome_message' => 'nullable|string|max:1000',
            'congratulations_message' => 'nullable|string|max:1000',
            'level' => 'required|in:beginner,intermediate,advanced,all-levels',
            'language' => 'required|string|max:10',
            'estimated_duration_minutes' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,published,archived',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'is_featured' => 'sometimes|boolean',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        $course = Course::create($data);
        if (! empty($data['primary_instructor_id'])) {
            $course->instructors()->syncWithoutDetaching([$data['primary_instructor_id']]);
        }
        return response()->json($course->load(['category', 'primaryInstructor']), 201);
    }

    public function update(Request $request, Course $course): JsonResponse
    {
        $this->ensureEditor($request);
        $data = $request->validate([
            'category_id' => 'sometimes|required|exists:lms_categories,id',
            'primary_instructor_id' => 'nullable|exists:lms_instructors,id',
            'title' => 'sometimes|required|string|max:180',
            'subtitle' => 'nullable|string|max:255',
            'slug' => 'sometimes|string|max:200|unique:lms_courses,slug,' . $course->id,
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
            'learning_objectives' => 'nullable|array',
            'learning_objectives.*' => 'string|max:500',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|max:500',
            'target_audience' => 'nullable|array',
            'target_audience.*' => 'string|max:500',
            'thumbnail_path' => 'nullable|string|max:255',
            'welcome_message' => 'nullable|string|max:1000',
            'congratulations_message' => 'nullable|string|max:1000',
            'level' => 'sometimes|required|in:beginner,intermediate,advanced,all-levels',
            'language' => 'sometimes|required|string|max:10',
            'estimated_duration_minutes' => 'nullable|integer|min:0',
            'status' => 'sometimes|required|in:draft,published,archived',
            'price' => 'sometimes|required|numeric|min:0',
            'currency' => 'sometimes|required|string|size:3',
            'is_featured' => 'sometimes|boolean',
        ]);
        $course->update($data);
        if (array_key_exists('primary_instructor_id', $data) && $data['primary_instructor_id']) {
            $course->instructors()->syncWithoutDetaching([$data['primary_instructor_id']]);
        }
        return response()->json($course->fresh(['category', 'primaryInstructor']));
    }

    public function destroy(Request $request, Course $course): JsonResponse
    {
        $this->ensureEditor($request);
        $course->delete();
        return response()->json(['message' => 'Course deleted']);
    }

    private function ensureEditor(Request $request): void
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin', 'instructor']), 403, 'Course editing access required');
    }
}
