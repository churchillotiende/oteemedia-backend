<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $financialPeriod?->name ?? 'Create Financial Period' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Financial Period" href="{{ route('financial-periods.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('financial-periods.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input label="Name" placeholder="Name of financial Period" wire:model="name" name="name" />
                        </div>

                        <div class="col-md-6">
                            <x-form.select label="Status" wire:model="status" name="status">
                                <option value="">Select Option</option>
                                <option value="open">Open</option>
                                <option value="closed">Closed</option>
                            </x-form.select>
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input type="date" label="Start of Financial Period" wire:model="start" name="start" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" label="End of Financial Period" wire:model="end" name="end" />
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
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
