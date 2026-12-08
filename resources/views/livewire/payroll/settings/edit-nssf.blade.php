<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit NSSF Setting">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Edit NSSF Setting" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <x-card.base>

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form action="{{ route('nssfsettings.store') }}" method="POST">
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="row" style="display:flex">
                                <div class="col-md-6">
                                    <x-form.input label="First Lower Limit" type="number" wire:model="first_lower_limit" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="First Upper Limit" type="number" wire:model="first_upper_limit" />
                                </div>
                            </div>

                            <div class="row" style="display:flex">
                                <div class="col-md-6">
                                    <x-form.input label="Second Lower Limit" type="number" wire:model="second_lower_limit" />
                                </div>
                                <div hidden class="col-md-6">
                                    <x-form.input label="Second Upper Limit" type="number" wire:model="second_upper_limit" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="col-row" style="display:flex">
                            <div class="col-md-6">
                                <x-form.input type="number" label="Employer Contribution" wire:model="first_employer_contribution" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="number" label="Employee Contribution" wire:model="first_employee_contribution" />
                            </div>
                        </div>
                        <div class="col-row" style="display:flex">
                            <div class="col-md-6">
                                <x-form.input type="number" label="Deduction Percent %" wire:model="deduction_percent" step="0.01" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Submit" type="submit" wire:click.prevent="update" />
                        </div>
                    </div>
                </div>

        </div>
        </form>
    </x-card.base>

</x-layouts.page>
