<?php

namespace App\Livewire\Lms;

use App\Models\Lms\Category;
use App\Models\Lms\Course;
use App\Models\Lms\Instructor;
use App\Models\Lms\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class LmsManager extends Component
{
    use WithPagination;

    public string $section = 'courses';

    #[Url]
    public string $search = '';

    public ?int $recordId = null;
    public bool $editing = false;

    public array $category = ['name' => '', 'slug' => '', 'description' => '', 'parent_id' => null, 'is_active' => true];
    public array $instructor = ['user_id' => null, 'headline' => '', 'bio' => '', 'avatar_path' => '', 'social_links' => ''];
    public array $plan = ['name' => '', 'slug' => '', 'description' => '', 'price' => 0, 'currency' => 'USD', 'billing_interval' => 'monthly', 'interval_count' => 1, 'trial_days' => 0, 'is_active' => true, 'course_ids' => []];

    public function mount(string $section = 'courses'): void
    {
        $this->authorizeAdmin();
        $this->section = in_array($section, ['courses', 'categories', 'instructors', 'subscription-plans']) ? $section : 'courses';
    }

    public function render()
    {
        $records = match ($this->section) {
            'categories' => Category::query()->when($this->search !== '', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))->latest()->paginate(10),
            'instructors' => Instructor::with('user')->when($this->search !== '', fn ($q) => $q->whereHas('user', fn ($u) => $u->where('first_name', 'like', "%{$this->search}%")->orWhere('surname', 'like', "%{$this->search}%")))->latest()->paginate(10),
            'subscription-plans' => SubscriptionPlan::query()->when($this->search !== '', fn ($q) => $q->where('name', 'like', "%{$this->search}%"))->latest()->paginate(10),
            default => Course::with(['category', 'primaryInstructor.user'])->when($this->search !== '', fn ($q) => $q->where('title', 'like', "%{$this->search}%"))->latest()->paginate(10),
        };

        return view('livewire.lms.lms-manager', [
            'records' => $records,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'users' => User::orderBy('first_name')->get(['id', 'first_name', 'surname', 'email']),
            'courses' => Course::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function newRecord(): void
    {
        $this->authorizeAdmin();
        $this->recordId = null;
        $this->editing = true;
        $this->category = ['name' => '', 'slug' => '', 'description' => '', 'parent_id' => null, 'is_active' => true];
        $this->instructor = ['user_id' => null, 'headline' => '', 'bio' => '', 'avatar_path' => '', 'social_links' => ''];
        $this->plan = ['name' => '', 'slug' => '', 'description' => '', 'price' => 0, 'currency' => 'USD', 'billing_interval' => 'monthly', 'interval_count' => 1, 'trial_days' => 0, 'is_active' => true, 'course_ids' => []];
    }

    public function editRecord(int $id): void
    {
        $this->authorizeAdmin();
        $this->recordId = $id;
        $this->editing = true;

        if ($this->section === 'categories') {
            $record = Category::findOrFail($id);
            $this->category = $record->only(['name', 'slug', 'description', 'parent_id', 'is_active']);
        } elseif ($this->section === 'instructors') {
            $record = Instructor::findOrFail($id);
            $this->instructor = array_merge($record->only(['user_id', 'headline', 'bio', 'avatar_path', 'social_links']), ['social_links' => is_array($record->social_links) ? json_encode($record->social_links) : '']);
        } elseif ($this->section === 'subscription-plans') {
            $record = SubscriptionPlan::with('courses')->findOrFail($id);
            $this->plan = array_merge($record->only(['name', 'slug', 'description', 'price', 'currency', 'billing_interval', 'interval_count', 'trial_days', 'is_active']), ['course_ids' => $record->courses->pluck('id')->map(fn ($id) => (int) $id)->all()]);
        }
    }

    public function saveCategory(): void
    {
        $this->authorizeAdmin();
        $data = $this->validate([
            'category.name' => 'required|string|max:120',
            'category.slug' => 'nullable|string|max:160',
            'category.description' => 'nullable|string',
            'category.parent_id' => 'nullable|exists:lms_categories,id',
            'category.is_active' => 'boolean',
        ])['category'];
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        $record = $this->recordId ? Category::findOrFail($this->recordId) : new Category;
        $record->fill($data);
        $record->save();
        $this->editing = false;
        $this->dispatch('saved', message: 'Category saved successfully');
    }

    public function saveInstructor(): void
    {
        $this->authorizeAdmin();
        $data = $this->validate([
            'instructor.user_id' => 'required|exists:users,id',
            'instructor.headline' => 'nullable|string|max:180',
            'instructor.bio' => 'nullable|string',
            'instructor.avatar_path' => 'nullable|string|max:255',
            'instructor.social_links' => 'nullable|string',
        ])['instructor'];

        $socialLinks = $data['social_links'] ? json_decode($data['social_links'], true) : null;
        if ($data['social_links'] && ! is_array($socialLinks)) {
            $this->addError('instructor.social_links', 'Social links must be valid JSON.');
            return;
        }
        $data['social_links'] = $socialLinks;

        $record = $this->recordId ? Instructor::findOrFail($this->recordId) : new Instructor;
        $record->fill($data);
        $record->save();
        $this->editing = false;
        $this->dispatch('saved', message: 'Instructor saved successfully');
    }

    public function savePlan(): void
    {
        $this->authorizeAdmin();
        $data = $this->validate([
            'plan.name' => 'required|string|max:120',
            'plan.slug' => 'nullable|string|max:160',
            'plan.description' => 'nullable|string',
            'plan.price' => 'required|numeric|min:0',
            'plan.currency' => 'required|string|size:3',
            'plan.billing_interval' => 'required|in:weekly,monthly,quarterly,yearly',
            'plan.interval_count' => 'required|integer|min:1',
            'plan.trial_days' => 'required|integer|min:0',
            'plan.is_active' => 'boolean',
            'plan.course_ids' => 'array',
            'plan.course_ids.*' => 'exists:lms_courses,id',
        ])['plan'];

        $courseIds = $data['course_ids'] ?? [];
        unset($data['course_ids']);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        $record = $this->recordId ? SubscriptionPlan::findOrFail($this->recordId) : new SubscriptionPlan;
        $record->fill($data);
        $record->save();
        $record->courses()->sync($courseIds);
        $this->editing = false;
        $this->dispatch('saved', message: 'Subscription plan saved successfully');
    }

    public function deleteRecord(int $id): void
    {
        $this->authorizeAdmin();
        match ($this->section) {
            'categories' => Category::findOrFail($id)->delete(),
            'instructors' => Instructor::findOrFail($id)->delete(),
            'subscription-plans' => SubscriptionPlan::findOrFail($id)->delete(),
            default => null,
        };
        $this->dispatch('saved', message: 'Record deleted successfully');
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
    }
}
