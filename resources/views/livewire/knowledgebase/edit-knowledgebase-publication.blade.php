<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $publication?->title ?? 'Create Publication' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Publications" href="{{ route('knowledgebase.publications') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('knowledgebase.publications') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.input label="Title*" placeholder="The publication name" wire:model="title" name="title" />
                </div>
                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Description" @updated="set('description', $event.detail)" />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <div class="row g-2">
                @foreach ($media as $idx => $file)
                    <div class="d-flex align-items-end gap-2">
                        <div class="pb-3">
                            <x-action.rm wire:click="removeField({{ $idx }})" />
                        </div>
                        <div class="flex-grow-1">
                            <x-form.input wire:key="{{ $file['uuid'] }}" type="file" wire:model="media.{{ $idx }}.value" name="media.{{ $idx }}.value">
                                <x-slot:label>
                                    <span class="d-flex justify-content-between w-100">
                                        <span>Media</span>
                                        @if ($file['path'])
                                            <a href="{{ \Storage::url($file['value']) }}" target="_blank" rel="noopener noreferrer">
                                                Download Current
                                            </a>
                                        @endif
                                    </span>
                                </x-slot:label>
                            </x-form.input>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-2">
                <x-action.button text="Add Field" outline="1" wire:click="addField()" icon="fa-solid fa-plus" size="sm" />
            </div>
        </x-card.base>

        <x-card.base>
            <x-action.button text="Save" type="submit" />
        </x-card.base>
    </form>

</x-layouts.page>
