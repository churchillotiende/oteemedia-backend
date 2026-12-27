<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper><x-oteelabs.nav.side /></x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ ucwords(str_replace('-', ' ', $section)) }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="LMS" />
            <x-nav.crumbs.active title="{{ ucwords(str_replace('-', ' ', $section)) }}" />
        </x-slot>
        @if ($section === 'courses')
            <x-slot:actions><a class="btn btn-primary" href="{{ route('lms.courses.edit') }}">Create Course</a></x-slot>
        @else
            <x-slot:actions><button type="button" class="btn btn-primary" wire:click="newRecord">Add New</button></x-slot>
        @endif
    </x-layouts.page-header>

    @if ($editing)
        <x-card.base>
            <h5 class="mb-3">{{ $recordId ? 'Edit' : 'Create' }} {{ ucwords(str_replace('-', ' ', $section)) }}</h5>

            @if ($section === 'categories')
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" wire:model="category.name"></div>
                    <div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" wire:model="category.slug"></div>
                    <div class="col-md-12"><label class="form-label">Description</label><textarea class="form-control" rows="3" wire:model="category.description"></textarea></div>
                    <div class="col-md-6"><label class="form-label">Parent</label><select class="form-control" wire:model="category.parent_id"><option value="">None</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
                    <div class="col-md-6 d-flex align-items-end"><label class="form-check"><input type="checkbox" class="form-check-input" wire:model="category.is_active"> Active</label></div>
                </div>
                <div class="mt-3"><button class="btn btn-primary" wire:click="saveCategory">Save</button> <button class="btn btn-secondary" wire:click="$set('editing', false)">Cancel</button></div>
            @elseif ($section === 'instructors')
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">User</label><select class="form-control" wire:model="instructor.user_id"><option value="">Select user</option>@foreach ($users as $user)<option value="{{ $user->id }}">{{ trim($user->first_name . ' ' . $user->surname) }} ({{ $user->email }})</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Headline</label><input class="form-control" wire:model="instructor.headline"></div>
                    <div class="col-md-12"><label class="form-label">Bio</label><textarea class="form-control" rows="4" wire:model="instructor.bio"></textarea></div>
                    <div class="col-md-6"><label class="form-label">Avatar Path</label><input class="form-control" wire:model="instructor.avatar_path"></div>
                    <div class="col-md-6"><label class="form-label">Social Links JSON</label><input class="form-control" wire:model="instructor.social_links" placeholder='{"linkedin":"..."}'></div>
                </div>
                <div class="mt-3"><button class="btn btn-primary" wire:click="saveInstructor">Save</button> <button class="btn btn-secondary" wire:click="$set('editing', false)">Cancel</button></div>
            @elseif ($section === 'subscription-plans')
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" wire:model="plan.name"></div>
                    <div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" wire:model="plan.slug"></div>
                    <div class="col-md-12"><label class="form-label">Description</label><textarea class="form-control" rows="3" wire:model="plan.description"></textarea></div>
                    <div class="col-md-3"><label class="form-label">Price</label><input type="number" step="0.01" class="form-control" wire:model="plan.price"></div>
                    <div class="col-md-2"><label class="form-label">Currency</label><input class="form-control" wire:model="plan.currency"></div>
                    <div class="col-md-3"><label class="form-label">Billing Interval</label><select class="form-control" wire:model="plan.billing_interval"><option value="weekly">Weekly</option><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="yearly">Yearly</option></select></div>
                    <div class="col-md-2"><label class="form-label">Interval</label><input type="number" class="form-control" wire:model="plan.interval_count"></div>
                    <div class="col-md-2"><label class="form-label">Trial Days</label><input type="number" class="form-control" wire:model="plan.trial_days"></div>
                    <div class="col-md-12"><label class="form-label">Included Courses</label><select multiple class="form-control" wire:model="plan.course_ids" size="5">@foreach ($courses as $course)<option value="{{ $course->id }}">{{ $course->title }}</option>@endforeach</select></div>
                    <div class="col-md-12"><label class="form-check"><input type="checkbox" class="form-check-input" wire:model="plan.is_active"> Active</label></div>
                </div>
                <div class="mt-3"><button class="btn btn-primary" wire:click="savePlan">Save</button> <button class="btn btn-secondary" wire:click="$set('editing', false)">Cancel</button></div>
            @endif
        </x-card.base>
    @endif

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3"><input class="form-control" wire:model.live.debounce.750ms="search" placeholder="Search"></div>
        <x-data.table>
            <x-slot:thead>
                @if ($section === 'courses')
                    <th>Title</th><th>Category</th><th>Status</th><th>Price</th><th class="text-end">Actions</th>
                @elseif ($section === 'categories')
                    <th>Name</th><th>Slug</th><th>Active</th><th class="text-end">Actions</th>
                @elseif ($section === 'instructors')
                    <th>Instructor</th><th>Headline</th><th>Email</th><th class="text-end">Actions</th>
                @else
                    <th>Name</th><th>Price</th><th>Interval</th><th>Active</th><th class="text-end">Actions</th>
                @endif
            </x-slot:thead>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        @if ($section === 'courses')
                            <td>{{ $record->title }}</td><td>{{ $record->category?->name }}</td><td>{{ ucfirst($record->status) }}</td><td>{{ $record->currency }} {{ number_format($record->price, 2) }}</td>
                            <td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('lms.courses.edit', $record->id) }}">Manage</a></td>
                        @elseif ($section === 'categories')
                            <td>{{ $record->name }}</td><td>{{ $record->slug }}</td><td>{{ $record->is_active ? 'Yes' : 'No' }}</td>
                            <td class="text-end"><button class="btn btn-sm btn-primary" wire:click="editRecord({{ $record->id }})">Edit</button> <button class="btn btn-sm btn-danger" wire:click="deleteRecord({{ $record->id }})" wire:confirm="Delete this category?">Delete</button></td>
                        @elseif ($section === 'instructors')
                            <td>{{ trim(($record->user?->first_name ?? '') . ' ' . ($record->user?->surname ?? '')) }}</td><td>{{ $record->headline }}</td><td>{{ $record->user?->email }}</td>
                            <td class="text-end"><button class="btn btn-sm btn-primary" wire:click="editRecord({{ $record->id }})">Edit</button> <button class="btn btn-sm btn-danger" wire:click="deleteRecord({{ $record->id }})" wire:confirm="Delete this instructor?">Delete</button></td>
                        @else
                            <td>{{ $record->name }}</td><td>{{ $record->currency }} {{ number_format($record->price, 2) }}</td><td>{{ $record->billing_interval }}</td><td>{{ $record->is_active ? 'Yes' : 'No' }}</td>
                            <td class="text-end"><button class="btn btn-sm btn-primary" wire:click="editRecord({{ $record->id }})">Edit</button> <button class="btn btn-sm btn-danger" wire:click="deleteRecord({{ $record->id }})" wire:confirm="Delete this plan?">Delete</button></td>
                        @endif
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>
        <x-nav.pagination>{{ $records->links() }}</x-nav.pagination>
    </x-card.base>
</x-layouts.page>
