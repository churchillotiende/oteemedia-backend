<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Task">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Project List" href="{{ route('partner.projects-list') }}" />
            <x-nav.crumbs.link title="Task List" href="{{ route('partner.task-list', $project_id) }}" />
            <x-nav.crumbs.active title="Create Task" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('partner.task-list', $project_id) }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">
                <div class="col-md-4">
                    <x-form.input label="Task Name" placeholder="Name" wire:model="name" />
                </div>
                <div class="col-md-4">
                    <x-form.select label="Status" wire:model="status">
                        <x-slot:slot>
                            <option>-- Select Status --</option>
                            <option value="In Review">In Review</option>
                            <option value="Open">Open</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Cancelled">Cancelled</option>
                            <option value="On Hold">On Hold</option>
                            <option value="To be Tested">To be Tested</option>
                            <option value="Closed">Closed</option>
                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.select label="Priority" wire:model="priority">
                        <x-slot:slot>
                            <option>-- Select Priority --</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </x-slot>
                    </x-form.select>
                </div>

            </div>
            {{-- --}}
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Description" placeholder="description" wire:model="description" />
                </div>
            </div>
            {{-- dates --}}
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-6">
                    <x-form.input label="Start Date" wire:model="start_date" type="date" />
                    @error('start_date')
                        <span class="text-danger text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6">
                    <x-form.input label="End Date" wire:model="end_date" type="date" />
                    @error('end_date')
                        <span class="text-danger text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div class="col-md-4">
                    <x-form.select label="Assigne" wire:model="user_id">
                        <x-slot:slot>
                            <option>-- Select Employee --</option>
                            @foreach ($employees as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
            </div>

            <div style="padding-top: 20px;">
                <x-action.button text="Submit" type="submit" />
            </div>
        </div>
    </form>

</x-layouts.page>
