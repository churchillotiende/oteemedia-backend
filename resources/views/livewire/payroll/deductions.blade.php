<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payroll">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Deductions" />
        </x-slot>
    </x-layouts.page-header>

    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Search Filter -->
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <!-- Section: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <!-- Form groups with labels and inputs -->
                        <div class="form-group form-focus select-focus">
                            <label for="deductionCategory">Deduction Category</label>
                            <select id="deductionCategory" class="select floating">
                                <option value="">BANK LOAN</option>
                            </select>
                        </div>

                        <div class="form-group form-focus select-focus">
                            <label for="deductionName">Deduction Name</label>
                            <select id="deductionName" class="select floating">
                                <option value=""></option>
                            </select>
                        </div>

                        <div class="form-group form-focus select-focus">
                            <label for="referenceNumber">Reference Number</label>
                            <select id="referenceNumber" class="select floating">
                                <option value=""></option>
                            </select>
                        </div>

                        <div class="row mt-3">
                            <div style="padding-top: 10px;">
                                <x-action.button text="Submit" type="submit" wire:click.prevent="store()" />
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-12">
                        <!-- Checkboxes and labels -->
                        <div class="form-check">
                            <input type="checkbox" id="recurrent" class="form-check-input">
                            <label for="recurrent" class="form-check-label">Recurrent</label>
                        </div>

                        <!-- More checkboxes and select -->
                        <div class="form-check">
                            <input type="checkbox" id="chargeFringe" class="form-check-input">
                            <label for="chargeFringe" class="form-check-label">Charge Fringe</label>
                        </div>

                        <!-- ... (more checkboxes) ... -->

                        <div class="form-check">
                            <input type="checkbox" id="showBalanceOnPayslip" class="form-check-input">
                            <label for="showBalanceOnPayslip" class="form-check-label">Show Balance On Payslip</label>
                        </div>

                        <div class="form-group">
                            <!-- Select dropdown for status -->
                            <label for="status">Status</label>
                            <select id="status" class="select floating">
                                <option value="">Active</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Content -->

    @section('script')
        <!-- ... (your existing script) ... -->
    @endsection
</x-layouts.page>
