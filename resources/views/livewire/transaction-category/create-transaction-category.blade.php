<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Transaction Categories">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Transaction Category" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('transaction-categories.index') }}" title="List Transaction Categories" />
        </x-slot>
    </x-layouts.page-header>

    <div class="row">
        <div class="col-md-12">
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-12">
                        <x-form.input label="Name" placeholder="Transaction Category" wire:model="name" required />
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <x-form.input label="Description" placeholder="Description" wire:model="notes" />
                    </div>
                </div>
                <br>
                <div class="row">
                    <div style="padding-top: 10px;">
                        <x-action.button text="Submit" type="submit" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts.page>
