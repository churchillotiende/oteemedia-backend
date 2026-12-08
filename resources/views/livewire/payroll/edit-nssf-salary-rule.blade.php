<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ 'Nssf Settings' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Nssf Settings" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <h4>Tier One</h4>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.input type="number" label="Upper Limit*" placeholder="Upper Limit" wire:model="tier_one_upper_limit" name="tier_one_upper_limit" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input type="number" label="Employee Amount (%)*" placeholder="Employee Amount" wire:model="tier_one_employee_pc" name="tier_one_employee_pc" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input type="number" label="Employer Amount (%)*" placeholder="Employer Amount" wire:model="tier_one_employer_pc" name="tier_one_employer_pc" />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <h4>Tier Two</h4>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <x-form.input type="number" label="Employee Amount (%)*" placeholder="Employee Amount" wire:model="tier_two_employee_pc" name="tier_two_employee_pc" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input type="number" label="Employer Amount (%)*" placeholder="Employer Amount" wire:model="tier_two_employer_pc" name="tier_two_employer_pc" />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <div class="col-12">
                <x-form.input type="number" label="Maximum NSSF Amount*" placeholder="Maximum NSSF Amount" wire:model="total_amount_cap" name="total_amount_cap" />

            </div>
        </x-card.base>

        <x-card.base>
            <x-action.button text="Save" type="submit" />
        </x-card.base>
    </form>
</x-layouts.page>
