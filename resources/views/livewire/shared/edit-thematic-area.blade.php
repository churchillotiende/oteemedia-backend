<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $thematicArea?->title ?? 'Create Thematic Area' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Thematic Areas" href="{{ route('thematic-areas') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('thematic-areas') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.input label="Title*" placeholder="The thematic area's title" wire:model="title" name="title" />
                </div>
                <div class="col-12">
                    <x-form.textarea label="Description" placeholder="Description" wire:model="description" name="description" />
                </div>
                <div class="col-12">
                    <x-form.checkbox label="Disable Thematic Area" wire:model="deactivated" name="deactivated" />
                </div>
            </div>
        </x-card.base>

        @canany(['thematic_areas.create', 'thematic_areas.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>
</x-layouts.page>
