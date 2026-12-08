<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Bank Settings">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Bank Settings" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('banks.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <x-card.base>

        <div class="col-md-9 form-section" id="job-details">
            <div class="row">
                <div class="col-sm-6">
                    <x-form.input label="Bank Name" wire:model="bank_name" name="bank_name" />
                </div>
            </div>

            <div class="row">

                <div class="col-sm-6">
                    <x-form.input label="Bank Code" placeholder="Bank Code" wire:model.lazy="bank_code" />
                </div>
                <div class="col-sm-6">
                    <x-form.input label="SWIFT" wire:model="swift" name="swift" />
                </div>
            </div>

            <div class="row">
                <div style="padding-top: 10px;">
                    <x-action.button text="Submit" type="submit" wire:click.prevent="store()" />
                </div>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>
