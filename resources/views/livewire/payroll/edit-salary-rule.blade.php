<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $salaryRule?->title ?? 'Create Salary Rule' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Salary Rules" href="{{ route('payroll.salary-rules') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('payroll.salary-rules') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <x-form.input label="Name*" placeholder="Name" wire:model="name" name="name" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.select label="Type*" placeholder="Type" wire:model="type" name="type">
                        <option value="" selected disabled>-- Select Type</option>
                        <option value="earning">Earning</option>
                        <option value="deduction">Deduction</option>
                    </x-form.select>
                </div>
                <div class="col-12 col-md-6" x-cloak x-show="$wire.type === 'deduction'">
                    <x-form.select label="Amount Type*" placeholder="Amount Type" wire:model="amount_type" name="amount_type">
                        <option value="" selected disabled>-- Select Amount Type</option>
                        <option value="percentage">Percentage</option>
                        <option value="fixed">Fixed</option>
                    </x-form.select>
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="Amount*" placeholder="Amount" wire:model="amount" name="amount" type="number" step="0.01" />
                </div>

                <div class="col-12 col-md-6" x-cloak x-show="$wire.amount_type === 'percentage'">
                    <x-form.input label="Cap Limit" placeholder="Cap Limit" wire:model="cap_limit" name="cap_limit" type="number" />
                </div>

                <div class="col-12 col-md-6" x-cloak x-show="$wire.type === 'deduction' || ($wire.type=='earning' && $wire.amount_type=='percentage' )">
                    <x-form.select wire:model="deducts_from" name="deducts_from">
                        <x-slot:label>
                            <span x-cloak x-show="$wire.type == 'deduction'">Deducts From</span>
                            <span x-cloak x-show="$wire.type == 'earning'">Earning From</span>
                        </x-slot:label>

                        <option value="" selected disabled>-- Select Target</option>
                        <option value="basic">Basic Salary</option>
                        <option value="gross">Gross Salary</option>
                    </x-form.select>
                </div>

                <div class="col-12 col-md-6" x-cloak x-show="$wire.type === 'deduction'">
                    <x-form.input label="Employer Amount" placeholder="Employer Amount" wire:model="employer_amount" name="employer_amount" type="number" />
                </div>

                <div class="col-12 col-md-6 pt-4 px-3" x-cloak x-show="$wire.type === 'earning'">
                    <x-form.checkbox label="Is Taxable" name="is_taxable" wire:model="is_taxable" />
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
