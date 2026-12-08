<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Issue">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Issue List" href="{{ route('project.issues') }}" />
            <x-nav.crumbs.active title="Edit Issue" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('project.issues') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">
                <div class="col-md-4">
                    <x-form.input label="Issue Name" placeholder="Name" wire:model="name" />
                </div>
                <div class="col-md-4">
                    <x-form.select label="Project" wire:model="project_id">
                        <x-slot:slot>
                            <option>-- Select Project --</option>
                            @foreach ($projects as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">

                    <x-form.input label="Due Date" wire:model="due_date" type="date" />

                </div>

            </div>
            {{-- --}}
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Description" placeholder="description" wire:model="description" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">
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
                <div class="col-md-4">
                    <x-form.select label="Issue to" wire:model="user_id" multiple>
                        <x-slot:slot>
                            <option>-- Select Employee(s) --</option>
                            {{-- <option value="all">Select All</option>  --}}
                            @foreach ($employees as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.select label="Status" wire:model="status">
                        <x-slot:slot>
                            <option>-- Select Status --</option>
                            <option value="Created">Created</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Read">Read</option>
                        </x-slot>
                    </x-form.select>
                </div>

                <div style="padding-top: 20px;">
                    <x-action.button text="Submit" type="submit" />
                </div>
            </div>
    </form>

</x-layouts.page>
