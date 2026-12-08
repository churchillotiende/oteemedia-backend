<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ 'PAYE Settings' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="PAYE Settings" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="col-12">
                <x-form.input type="number" label="Tax Relief Amount Contribution (KES)" placeholder="Tax Relief Contribution Amount" wire:model="relief_amount"
                    name="relief_amount" />

            </div>
        </x-card.base>

        @foreach ($tiers as $idx => $tier)
            <x-card.base key="{{ $tier['uuid'] }}">
                <div class="d-flex col-12 align-items-end gap-2">
                    <x-action.button outline="1" wire:click="removeTier({{ $idx }})" icon="fa-solid fa-xmark" color="danger" size="sm" />
                    <section class="row g-2 flex-grow-1">
                        <div class="col-12 col-md-4">
                            <x-form.input type="number" label="From*" placeholder="From" wire:model="tiers.{{ $idx }}.from" name="tiers.{{ $idx }}.from" />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form.input type=number label="To*" placeholder="To" wire:model="tiers.{{ $idx }}.to" name="tiers.{{ $idx }}.to" />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form.input type=number label="Amount*" placeholder="Amount" wire:model="tiers.{{ $idx }}.amount" name="tiers.{{ $idx }}.amount"
                                step="0.01" />
                        </div>
                    </section>
                </div>
            </x-card.base>
        @endforeach

        <div class="d-flex justify-content-center my-2">
            <x-action.button text="Add Tier" outline="1" wire:click="addTier" icon="fa-solid fa-plus" size="sm" />
        </div>

        <x-card.base>
            <x-action.button text="Save" type="submit" />
        </x-card.base>
    </form>
</x-layouts.page>
