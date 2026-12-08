<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Country">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Partner Regions" href="{{ route('partner.regions') }}" />
            <x-nav.crumbs.link title="Create Country" href="{{ route('partner.create-country') }}" />
            <x-nav.crumbs.active title="Edit Country" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="col-md-6">
                <x-form.input label="Name" wire:model="name" />
                <div style="padding-top: 10px;">
                    <x-action.button text="Update" type="submit" />
                </div>

            </div>
        </div>
    </form>

</x-layouts.page>
