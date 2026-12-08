<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $minute?->title ?? 'Create Minute' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Minute" href="{{ route('minutes.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('minutes.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <x-form.input label="Meeting Title*" placeholder="The meeting's title" wire:model="title" name="title" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="Meeting Date*" placeholder="The meeting's date" wire:model="meeting_date" type="date" name="meeting_date" />
                </div>

                <div class="col-12">
                    <livewire:components.trix :value="$description" label="Meeting Description" @updated="set('description', $event.detail)" />
                </div>

                <div class="col-12">
                    <x-form.input type="file" wire:model="media_path" name="media_path" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>Upload Meeting</span>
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

        @canany(['minutes.create', 'minutes.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>

</x-layouts.page>
