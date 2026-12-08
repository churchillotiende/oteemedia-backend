<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $currency?->currency ?? 'Create Currency' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Currencies" href="{{ route('currency.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('currency.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input label="Name" placeholder="Name of Currency" wire:model="currency" name="currency" />
                        </div>

                        <div class="col-md-6">
                            <x-form.select label="Status" wire:model="status" name="status">
                                <option value="">Select Option</option>
                                <option value="open">Open</option>
                                <option value="closed">Closed</option>
                            </x-form.select>
                        </div>

                    </div>

                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Save" type="submit" />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>
