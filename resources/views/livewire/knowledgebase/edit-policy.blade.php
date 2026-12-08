<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $policy?->title ?? 'Create Policy' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Policy" href="{{ route('knowledgebase.policies') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('knowledgebase.policies') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <x-form.input label="Title*" placeholder="The policy's title" wire:model="title" name="title" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.select label="Department*" wire:model.live="department_id" name="department_id" autocomplete="off">
                        <option value="-1" disabled>Select Department</option>
                        @foreach ($this->departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>

                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Description" @updated="set('description', $event.detail)" />
                </div>

                <div class="col-12">
                    <x-form.input type="file" wire:model="media_path" name="media_path" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>Document</span>
                                @if ($current_path)
                                    <a href="{{ \Storage::url($current_path) }}" target="_blank" rel="noopener noreferrer">
                                        Download Current
                                    </a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>
                </div>
            </div>
        </x-card.base>

        @canany(['policies.create', 'policies.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>

</x-layouts.page>
