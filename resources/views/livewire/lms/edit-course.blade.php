<x-layouts.page>
    <x-slot:sidenav><x-nav.side.wrapper><x-oteelabs.nav.side /></x-nav.side.wrapper></x-slot>

    <x-layouts.page-header title="{{ $course->exists ? 'Edit Course' : 'Create Course' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="LMS Courses" href="{{ route('lms.courses') }}" />
            <x-nav.crumbs.active title="{{ $course->exists ? 'Edit' : 'Create' }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Title</label><input class="form-control" wire:model="courseData.title"></div>
            <div class="col-md-6"><label class="form-label">Subtitle</label><input class="form-control" wire:model="courseData.subtitle"></div>
            <div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" wire:model="courseData.slug"></div>
            <div class="col-md-6"><label class="form-label">Category</label><select class="form-control" wire:model="courseData.category_id"><option value="">Select category</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Primary Instructor</label><select class="form-control" wire:model="courseData.primary_instructor_id"><option value="">None</option>@foreach ($instructors as $instructor)<option value="{{ $instructor->id }}">{{ trim(($instructor->user?->first_name ?? '') . ' ' . ($instructor->user?->surname ?? '')) }}</option>@endforeach</select></div>
            <div class="col-md-12"><label class="form-label">Summary</label><textarea class="form-control" rows="2" wire:model="courseData.summary"></textarea></div>
            <div class="col-md-12"><label class="form-label">Description</label><textarea class="form-control" rows="5" wire:model="courseData.description"></textarea></div>
            <div class="col-md-4"><label class="form-label">What students will learn (one per line)</label><textarea class="form-control" rows="4" wire:model="courseData.learning_objectives_text"></textarea></div>
            <div class="col-md-4"><label class="form-label">Requirements (one per line)</label><textarea class="form-control" rows="4" wire:model="courseData.requirements_text"></textarea></div>
            <div class="col-md-4"><label class="form-label">Target audience (one per line)</label><textarea class="form-control" rows="4" wire:model="courseData.target_audience_text"></textarea></div>
            <div class="col-md-3"><label class="form-label">Language</label><input class="form-control" wire:model="courseData.language" maxlength="10"></div>
            <div class="col-md-3"><label class="form-label">Estimated Duration (minutes)</label><input type="number" min="0" class="form-control" wire:model="courseData.estimated_duration_minutes"></div>
            <div class="col-md-3"><label class="form-label">Level</label><select class="form-control" wire:model="courseData.level"><option value="beginner">Beginner</option><option value="intermediate">Intermediate</option><option value="advanced">Advanced</option><option value="all-levels">All Levels</option></select></div>
            <div class="col-md-3"><label class="form-label">Status</label><select class="form-control" wire:model="courseData.status"><option value="draft">Draft</option><option value="published">Published</option><option value="archived">Archived</option></select></div>
            <div class="col-md-2"><label class="form-label">Price</label><input type="number" step="0.01" class="form-control" wire:model="courseData.price"></div>
            <div class="col-md-2"><label class="form-label">Currency</label><input class="form-control" wire:model="courseData.currency"></div>
            <div class="col-md-2 d-flex align-items-end"><label class="form-check"><input type="checkbox" class="form-check-input" wire:model="courseData.is_featured"> Featured</label></div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary" wire:click="saveCourse">Save Course</button>
            @if ($course->exists)
                <button class="btn btn-danger" wire:click="deleteCourse" wire:confirm="Delete this course and all its content?">Delete Course</button>
            @endif
        </div>
    </x-card.base>

    @if ($course->exists)
        <x-card.base>
            <h5>Course Curriculum — Sections &amp; Lectures</h5>
            <div class="row g-2 mb-3">
                <div class="col-md-4"><input class="form-control" wire:model="moduleData.title" placeholder="Section title"></div>
                <div class="col-md-5"><input class="form-control" wire:model="moduleData.description" placeholder="Description"></div>
                <div class="col-md-1"><input type="number" class="form-control" wire:model="moduleData.sort_order" placeholder="Order"></div>
                <div class="col-md-2"><button class="btn btn-primary w-100" wire:click="saveModule">{{ $moduleEditingId ? 'Update Section' : 'Add Section' }}</button></div>
            </div>

            @foreach ($course->modules as $module)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>{{ $module->sort_order }}. {{ $module->title }}</strong>
                        <div>
                            <button class="btn btn-sm btn-primary" wire:click="editModule({{ $module->id }})">Edit Section</button>
                            <button class="btn btn-sm btn-danger" wire:click="deleteModule({{ $module->id }})" wire:confirm="Delete this section and its lectures?">Delete Section</button>
                        </div>
                    </div>

                    @foreach ($module->lessons as $lesson)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $lesson->sort_order }}. {{ $lesson->title }} <small class="text-muted">({{ $lesson->type }}{{ $lesson->is_free_preview ? ', free preview' : '' }})</small></span>
                            <div>
                                <button class="btn btn-sm btn-primary" wire:click="editLesson({{ $lesson->id }})">Edit</button>
                                <button class="btn btn-sm btn-danger" wire:click="deleteLesson({{ $lesson->id }})" wire:confirm="Delete this lecture?">Delete</button>
                            </div>
                        </div>
                    @endforeach

                    <div class="row g-2 mt-2">
                        <div class="col-md-3"><input class="form-control" wire:model="lessonData.title" placeholder="Lecture title"></div>
                        <div class="col-md-2"><select class="form-control" wire:model="lessonData.type"><option value="text">Text</option><option value="video">Video</option></select></div>
                        <div class="col-md-3"><input class="form-control" wire:model="lessonData.video_url" placeholder="Video URL"></div>
                        <div class="col-md-2"><input type="number" class="form-control" wire:model="lessonData.sort_order" placeholder="Order"></div>
                        <div class="col-md-2"><button class="btn btn-secondary w-100" wire:click="saveLesson({{ $module->id }})">{{ $lessonEditingId ? 'Update Lecture' : 'Add Lecture' }}</button></div>
                        <div class="col-md-12"><textarea class="form-control" rows="3" wire:model="lessonData.content" placeholder="Text lecture content"></textarea></div>
                        <div class="col-md-12"><label class="form-check"><input type="checkbox" class="form-check-input" wire:model="lessonData.is_free_preview"> Free preview</label></div>
                    </div>
                </div>
            @endforeach
        </x-card.base>
    @endif
</x-layouts.page>
