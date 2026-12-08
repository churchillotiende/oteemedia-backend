<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $salaryStructure?->name ?? 'Create Salary Structure' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Salary Structures" href="{{ route('payroll.salary-structures') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('payroll.salary-structures') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.input label="Name*" placeholder="Name" wire:model="name" name="name" />
                </div>

                <div class="col-12 col-md-4 pt-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="has_paye" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-3 pt-1 text-nowrap d-flex flex-column">
                            <span>Has PAYE</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 pt-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="has_nssf" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-3 pt-1 text-nowrap d-flex flex-column">
                            <span>Has NSSF</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 pt-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="has_nhif" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-3 pt-1 text-nowrap d-flex flex-column">
                            <span>Has NHIF</span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <x-form.textarea label="Description" placeholder="Description" wire:model="description" name="description" />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <h5>Employees</h5>
            <div class="row g-3">
                @foreach ($structure_employees as $idx => $employee)
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="structure_employees.{{ $idx }}.value" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 text-nowrap d-flex flex-column">
                            <span> {{ $employee['name'] }} </span>
                            <span> {{ $employee['email'] }} </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card.base>

        @foreach ($structure_amounts as $idx => $amount)
            <x-card.base key="{{ $amount['uuid'] }}">
                <div class="d-flex col-12 align-items-end gap-2">
                    <x-action.button outline="1" wire:click="removeAmount({{ $idx }})" icon="fa-solid fa-xmark" color="danger" size="sm" />
                    <section class="row g-2 flex-grow-1 align-items-end">
                        <div class="col-12 col-md-3">
                            <x-form.input label="Name*" placeholder="Name" wire:model="structure_amounts.{{ $idx }}.name"
                                name="structure_amounts.{{ $idx }}.name" />
                        </div>
                        <div class="col-12 col-md-3">
                            <x-form.select label="Type*" placeholder="Type" wire:model.live.debounce.750ms="structure_amounts.{{ $idx }}.type"
                                name="structure_amounts.{{ $idx }}.type">
                                <option value="" selected disabled>--Select Type</option>
                                <option value="earning">Earning</option>
                                <option value="deduction">Deduction</option>
                            </x-form.select>
                        </div>
                        <div class="col-12 col-md-3">
                            <x-form.input label="Amount*" placeholder="Amount" type="number" wire:model="structure_amounts.{{ $idx }}.amount"
                                name="structure_amounts.{{ $idx }}.amount" />
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="col-12 col-md-4 col-lg-3 d-flex p-2">
                                <label class="custom_check">
                                    <input type="checkbox" wire:model="structure_amounts.{{ $idx }}.is_taxable" />
                                    <span class="checkmark"></span>
                                </label>
                                <div class="px-3 pt-1 text-nowrap d-flex flex-column">
                                    <span>Is Taxable</span>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </x-card.base>
        @endforeach

        <div class="d-flex justify-content-center my-2">
            <x-action.button text="Add Amount" outline="1" wire:click="addAmount" icon="fa-solid fa-plus" size="sm" />
        </div>

        @canany(['thematic_areas.create', 'thematic_areas.update'])
            <x-card.base>
                <x-action.button text="Save" type="submit" />
            </x-card.base>
        @endcanany
    </form>
</x-layouts.page>
