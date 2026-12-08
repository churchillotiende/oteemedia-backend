<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payroll">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Generate Payroll" />
        </x-slot>

    </x-layouts.page-header>

    <div class="" role="dialog">
        <div class="">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <x-form.input label="Year" type="month" wire:model.live="year" max="{{ date('Y-m') }}" name="year" />
                        </div>

                        {{-- <div class="col-sm-6">
                                <x-form.select label="Month" wire:model="month">
                                    <x-slot name="slot">
                                        @php
                                        $currentYear = $this->year; // Get the selected year
                                        $currentMonth = date('n'); // Get the current month (without leading zeros)
                                        $currentMonthName = date('F'); // Get the name of the current month
                                        @endphp
                                        @foreach (range(1, 12) as $monthIndex)
                                        @php
                                        $monthName = date('F', mktime(0, 0, 0, $monthIndex, 1));
                                        $disabled = $this->isMonthDisabled($currentYear, $monthName, $this->status);
                                        @endphp
                                        <option value="{{ $monthName }}" {{ $disabled ? 'disabled' : '' }}>
                            {{ $monthName }}
                            </option>
                            @endforeach
                            </x-slot>
                            </x-form.select>
                        </div> --}}

                        <div class="col-md-6">
                            <x-form.select label="Status" wire:model.live="status">
                                <x-slot:slot>
                                    <option>-- Select Status --</option>
                                    <option value="Open">Open</option>
                                    <option value="Closed">Closed</option>
                                </x-slot>
                            </x-form.select>
                        </div>
                        <div hidden class="col-md-6">
                            <div class="form-group">
                                <label>Employee No</label>
                                <select class="select" wire:model.defer="employee_id">
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->id }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div hidden class="col-md-6">
                            <div class="form-group">
                                <label>Employee Name</label>
                                <select class="select form-control" id="gender" name="departmemt" wire:model.defer="department">
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->name }}">{{ $employee->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div hidden class="col-md-6 mt-3">
                            <div class="form-group">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">
                                                <div class="form-check">
                                                    <label class="form-check-label" for="checkboxHeader">Type of
                                                        Employment</label>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="checkbox1">
                                                    <label class="form-check-label" for="checkbox1">Permanent</label>
                                                </div>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="checkbox2">
                                                    <label class="form-check-label" for="checkbox2">Contract</label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div hidden class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Select Employees
                                </label>
                            </div>
                        </div>
                        <div hidden class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Allow Employees to access payslips for this month
                                </label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div style="padding-top: 10px;">
                                    <x-action.button outline="1" wire:click.prevent="PayrollCalculator()" text="Run Payroll Calculations" type="submit" />
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div style="padding-top: 10px;">
                                    <x-action.button wire:click.prevent="getExcel()" text="Generate Payroll" type="submit" />
                                </div>
                            </div>

                            <div hidden class="col-md-4">
                                <div class="form-group">
                                    <button wire:click.prevent="PayrollCalculator()" class="btn btn-secondary submit-btn ">Run Payroll Calculations</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </x-layouts.page-header>
