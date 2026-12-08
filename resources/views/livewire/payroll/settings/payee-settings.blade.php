<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payroll">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payee Settings" />
        </x-slot>
    </x-layouts.page-header>
    <div class="content container-fluid">
        <!-- Page Header -->
        <div hidden class="page-header">
            <div class="row align-lists-center">
                <div class="col">
                    <h3 class="page-title">Payee Settings</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active">Payee Settings</li>
                    </ul>
                </div>

            </div>
        </div>
        <!-- /Page Header -->

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form action="{{ route('payeesettings.store') }}" method="POST">
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="col-md-12">
                            <x-form.input label="Lower Limit*" placeholder="Lower Limit" wire:model="lower_limit" name="lower_limit" type="number" />
                        </div>
                        <div class="form-group">
                            <x-form.input label="Upper Limit*" placeholder="Upper Limit" wire:model="upper_limit" name="upper_limit" type="number" />
                        </div>

                        <div class="form-group">
                            <x-form.input label="Deduction %" placeholder="Deduction" wire:model="deduction" name="deduction" type="number" />
                        </div>
                        <div hidden class="form-group">
                            <label class="focus-label">Factor Fox Tax Free Renumeration With Housing Provided
                            </label>
                            <input type="text" class="form-control floating" name="tfr_with_housing" wire:model.defer="tfr_with_housing">
                        </div>
                        <div hidden class="form-group">
                            <label class="focus-label">Factor Fox Tax Free Renumeration Without Housing</label>
                            <input type="text" class="form-control floating" name="tfr_without_housing" wire:model.defer="tfr_without_housing">
                        </div>
                        <div hidden class="form-group">
                            <h4">Validity Period</h4>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Valid From</label>
                                        <input type="date" class="form-control floating" name="validate_from" wire:model.defer="validate_from">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Valid To</label>
                                        <input type="text" class="form-control floating" name="validate_to" wire:model.defer="validate_to">
                                    </div>
                                </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div style="padding-top: 10px;">
                                    <x-action.button text="Submit" type="submit" wire:click.prevent="store()" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
</x-layouts.page>
