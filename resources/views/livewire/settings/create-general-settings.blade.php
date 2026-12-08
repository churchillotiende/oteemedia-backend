<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Create Company Settings">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Company Settings List" href="{{ route('general-settings.list') }}" />
            <x-nav.crumbs.active title="Create Company Settings" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('general-settings.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <x-form.input label="Company Name" placeholder="Name" wire:model="name" />
                </div>

                <div class="col-md-3">

                    <x-form.input label="Company Code" placeholder="Code" wire:model="code" />

                </div>

                <div class="col-md-3">
                    <x-form.input label="Email" placeholder="Email" wire:model="email" />
                </div>

            </div>
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-6">
                    <x-form.input label="Address" placeholder="Address" wire:model="address" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Phone Number" placeholder="Phone Number" wire:model="phone" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="KRA Pin" placeholder="KRA Pin" wire:model="kra_pin" name="kra_pin" />
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

                <div style="padding-top: 20px;">
                    <x-action.button text="Submit" type="submit" />
                </div>
            </div>
    </form>

</x-layouts.page>
