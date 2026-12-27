<?php

namespace App\Livewire\Lms;

use App\Models\Lms\Category;
use App\Models\Lms\Course;
use App\Models\Lms\Instructor;
use App\Models\Lms\Lesson;
use App\Models\Lms\Module;
use Illuminate\Support\Str;
use Livewire\Component;

class EditCourse extends Component
{
    public ?Course $course = null;
    public array $courseData = [];
    public array $moduleData = ['title' => '', 'description' => '', 'sort_order' => 0];
    public array $lessonData = ['title' => '', 'type' => 'article', 'content' => '', 'video_url' => '', 'video_provider' => '', 'video_asset_id' => '', 'duration_seconds' => null, 'is_free_preview' => false, 'is_published' => true, 'sort_order' => 0];
    public ?int $moduleId = null;
    public ?int $moduleEditingId = null;
    public ?int $lessonEditingId = null;

    public function mount(?int $course_id = null): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin', 'instructor']), 403);
        $this->course = $course_id ? Course::with(['category', 'modules.lessons', 'instructors'])->findOrFail($course_id) : new Course;
        $this->courseData = $this->course->exists
            ? array_merge($this->course->only(['category_id', 'primary_instructor_id', 'title', 'subtitle', 'slug', 'summary', 'description', 'thumbnail_path', 'level', 'language', 'estimated_duration_minutes', 'status', 'price', 'currency', 'is_featured', 'welcome_message', 'congratulations_message']), [
                'learning_objectives_text' => implode("\n", $this->course->learning_objectives ?? []),
                'requirements_text' => implode("\n", $this->course->requirements ?? []),
                'target_audience_text' => implode("\n", $this->course->target_audience ?? []),
            ])
            : ['category_id' => null, 'primary_instructor_id' => null, 'title' => '', 'subtitle' => '', 'slug' => '', 'summary' => '', 'description' => '', 'learning_objectives_text' => '', 'requirements_text' => '', 'target_audience_text' => '', 'thumbnail_path' => '', 'level' => 'beginner', 'language' => 'en', 'estimated_duration_minutes' => null, 'status' => 'draft', 'price' => 0, 'currency' => 'USD', 'is_featured' => false, 'welcome_message' => '', 'congratulations_message' => ''];
    }

    public function render()
    {
        return view('livewire.lms.edit-course', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'instructors' => Instructor::with('user')->get(),
        ]);
    }

    public function saveCourse()
    {
        $data = $this->validate([
            'courseData.category_id' => 'required|exists:lms_categories,id',
            'courseData.primary_instructor_id' => 'nullable|exists:lms_instructors,id',
            'courseData.title' => 'required|string|max:180',
            'courseData.subtitle' => 'nullable|string|max:255',
            'courseData.slug' => 'nullable|string|max:200',
            'courseData.summary' => 'nullable|string',
            'courseData.description' => 'nullable|string',
            'courseData.learning_objectives_text' => 'nullable|string',
            'courseData.requirements_text' => 'nullable|string',
            'courseData.target_audience_text' => 'nullable|string',
            'courseData.thumbnail_path' => 'nullable|string|max:255',
            'courseData.welcome_message' => 'nullable|string|max:1000',
            'courseData.congratulations_message' => 'nullable|string|max:1000',
            'courseData.level' => 'required|in:beginner,intermediate,advanced,all-levels',
            'courseData.language' => 'required|string|max:10',
            'courseData.estimated_duration_minutes' => 'nullable|integer|min:0',
            'courseData.status' => 'required|in:draft,published,archived',
            'courseData.price' => 'required|numeric|min:0',
            'courseData.currency' => 'required|string|size:3',
            'courseData.is_featured' => 'boolean',
        ])['courseData'];
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        foreach (['learning_objectives', 'requirements', 'target_audience'] as $field) {
            $textField = $field . '_text';
            $data[$field] = collect(preg_split('/\\r\\n|\\r|\\n/', $data[$textField] ?? ''))
                ->map(fn ($value) => trim($value))
                ->filter()
                ->values()
                ->all();
            unset($data[$textField]);
        }

        $this->course->fill($data);
        $this->course->save();
        if (! empty($data['primary_instructor_id'])) {
            $this->course->instructors()->syncWithoutDetaching([$data['primary_instructor_id']]);
        }

        return redirect()->route('lms.courses.edit', $this->course->id)->with('message.success', 'Course saved successfully');
    }

    public function saveModule()
    {
        $this->validate(['moduleData.title' => 'required|string|max:180', 'moduleData.description' => 'nullable|string', 'moduleData.sort_order' => 'integer|min:0']);
        if ($this->moduleEditingId) {
            $module = Module::whereKey($this->moduleEditingId)->where('course_id', $this->course->id)->firstOrFail();
            $module->update($this->moduleData);
        } else {
            $this->course->modules()->create($this->moduleData);
        }
        $this->moduleEditingId = null;
        $this->moduleData = ['title' => '', 'description' => '', 'sort_order' => 0];
        $this->course->load('modules.lessons');
    }

    public function editModule(int $moduleId): void
    {
        $module = Module::whereKey($moduleId)->where('course_id', $this->course->id)->firstOrFail();
        $this->moduleEditingId = $module->id;
        $this->moduleData = $module->only(['title', 'description', 'sort_order']);
    }

    public function deleteModule(int $moduleId): void
    {
        Module::whereKey($moduleId)->where('course_id', $this->course->id)->delete();
        $this->course->load('modules.lessons');
    }

    public function saveLesson(int $moduleId)
    {
        $this->validate(['lessonData.title' => 'required|string|max:180', 'lessonData.type' => 'required|in:text,video', 'lessonData.content' => 'nullable|string', 'lessonData.video_url' => 'nullable|string|max:2048', 'lessonData.duration_seconds' => 'nullable|integer|min:0', 'lessonData.is_free_preview' => 'boolean', 'lessonData.sort_order' => 'integer|min:0']);
        $module = Module::whereKey($moduleId)->where('course_id', $this->course->id)->firstOrFail();
        if ($this->lessonEditingId) {
            $lesson = Lesson::whereKey($this->lessonEditingId)->where('module_id', $module->id)->firstOrFail();
            $lesson->update($this->lessonData);
        } else {
            $module->lessons()->create($this->lessonData);
        }
        $this->lessonEditingId = null;
        $this->lessonData = ['title' => '', 'type' => 'text', 'content' => '', 'video_url' => '', 'duration_seconds' => null, 'is_free_preview' => false, 'sort_order' => 0];
        $this->course->load('modules.lessons');
    }

    public function editLesson(int $lessonId): void
    {
        $lesson = Lesson::whereKey($lessonId)->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))->firstOrFail();
        $this->lessonEditingId = $lesson->id;
        $this->lessonData = $lesson->only(['title', 'type', 'content', 'video_url', 'duration_seconds', 'is_free_preview', 'sort_order']);
    }

    public function deleteLesson(int $lessonId): void
    {
        Lesson::whereKey($lessonId)->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))->delete();
        $this->course->load('modules.lessons');
    }

    public function deleteCourse()
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $this->course->delete();
        return redirect()->route('lms.courses')->with('message.success', 'Course deleted successfully');
    }
}
