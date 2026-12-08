<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payslip">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payslip" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printEmployeeSalary({{ $salary->id }})" />
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal" />

            <x-action.back-link href="{{ route('salaries') }}" title="Back" />

        </x-slot>
    </x-layouts.page-header>

    @if (!empty($salary))

        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <div class="card">
                    <div class="card-body">
                        <div style="display:flex;justify-content:space-between">
                            <img src="https://oteelabs.bluestron.co.ke/assets/logos/logo-color.png" class="inv-logo" alt="Logo" />
                            <h6 class="mt-4">OteeLabs Address</h6>

                        </div>
                        <h5 class="payslip-title">
                            Payslip for the month of {{ $salary->month }}
                            {{ date('Y', strtotime($salary->year)) }}<br />
                        </h5>
                        <h5>
                            Employee Name : {{ $salary->employee->surname }}
                        </h5>
                        <h5>
                            Email Address : {{ $salary->employee->email }}
                        </h5>

                        <div class="row">
                            <div class="col-sm-6">
                                <div>
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td><strong class="float-start">Basic Salary</strong> <span class="float-end">{{ number_format($salary->basic_salary, 2) }}</span>
                                                </td>
                                            </tr>

                                            @foreach ($salary->employee->fields as $field)
                                                <tr>
                                                    @if ($field->type === 'Income')
                                                        <td><strong class="float-start">{{ $field->title }}</strong>
                                                            <span class="float-end">{{ number_format($field->description, 2) }}</span>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach

                                            <tr>
                                                <td><strong class="float-start">Total Allowances</strong> <span
                                                        class="float-end">{{ number_format($salary->total_allowances, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Gross Salary</strong> <span class="float-end">{{ number_format($salary->gross_salary, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Deductions Before Tax</strong> <span class="float-end"></span></td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">NSSF</strong> <span class="float-end"><strong>
                                                            -{{ number_format($salary->nssf_amount, 2) }}</strong></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Salary Advance</strong> <span class="float-end"><strong>
                                                            -{{ number_format($salary->salary_advance, 2) }}</strong></span>
                                                </td>
                                            </tr>

                                            @foreach ($salary->employee->fields as $field)
                                                <tr>
                                                    @if ($field->type === 'Deductions')
                                                        <td><strong class="float-start">{{ $field->title }}</strong>
                                                            <span class="float-end">-{{ number_format($field->description, 2) }}</span>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div>
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td><strong class="float-start">Total Deductions Before Tax</strong>
                                                    <span class="float-end"><strong>-{{ number_format($salary->total_deductions_before_tax, 2) }}</strong></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Taxable Pay</strong> <span class="float-end"><strong>
                                                            {{ number_format($salary->taxable_pay, 2) }}</strong></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Less Personal Reliefs</strong> <span class="float-end"></span></td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Tax Relief</strong> <span class="float-end">{{ number_format($salary->tax_relief, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">P.A.Y.E</strong> <span class="float-end">-{{ number_format($salary->payee_amount, 2) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Deductions After Tax</strong> <span
                                                        class="float-end"><strong>{{ number_format($salary->total_deductions_after_tax, 2) }}</strong></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Total Deductions After Tax</strong>
                                                    <span class="float-end"><strong>-{{ number_format($salary->nhif_amount, 2) }}</strong></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong class="float-start">Net Pay</strong> <span
                                                        class="float-end"><strong>{{ number_format($salary->net_pay, 2) }}</strong></span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <span class="mt-3" style="display:flex;justify-content:space-between;">
                            <h5 class="mb-2"><strong>Personal Info:</strong></h5>
                            <h5 class="mb-2"></h5>
                        </span>
                        <div class="" style="display:flex;justify-content:space-between;border-bottom:1px solid">

                            <div class="">
                                <span class="mt-3" style="display:flex;justify-content:space-between;">
                                    <h5 class="mb-2"><strong>Payment Mode:</strong></h5>
                                    <h5 class="mb-2"></h5>
                                </span>
                                <span class="mt-3" style="display:flex;justify-content:space-between;">
                                    <h5 class="mb-2"><strong>Bank Name:</strong></h5>
                                    <h5 class="mb-2">{{ $salary->employee->bankDetails->bank_name }}</h5>
                                </span>
                                <span class="mt-3" style="display:flex;justify-content:space-between;">
                                    <h5 class="mb-2"><strong>Bank Branch:</strong></h5>
                                    <h5 class="mb-2">{{ $salary->employee->bankDetails->bank_name }}</h5>
                                </span>
                                <span class="mt-3" style="display:flex;justify-content:space-between;">
                                    <h5 class="mb-2"><strong>Bank Account:</strong></h5>
                                    <h5 class="mb-2">{{ $salary->employee->bankDetails->branch_name }}</h5>
                                </span>
                            </div>

                            <div class="">
                                <span class="mt-3" style="display:flex;justify-content:space-between;">
                                    <h5 class="mb-2"><strong>ID:</strong></h5>
                                    <h5 class="mb-2">{{ $salary->employee->national_id }}</h5>
                                </span>
                                <span class="mt-3" style="display:flex;justify-content:space-between;">
                                    <h5 class="mb-2"><strong>PIN:</strong></h5>
                                    <h5 class="mb-2">{{ $salary->employee->statutory?->kra_pin }}</h5>
                                </span>
                                <span class="mt-3" style="display:flex;justify-content:space-between;">
                                    <h5 class="mb-2"><strong>NSSF:</strong></h5>
                                    <h5 class="mb-2">{{ $salary->employee->statutory?->nssf_number }}</h5>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    @endif
    </div>
    <x-layouts.modal id="sendEmailModal" title="Send Payslip via Mail" size="md">
        <form class="row g-2" wire:submit.prevent="sendEmails">
            <div class="col-12" key="key">
                <x-form.input label="Employee Email" wire:model="email" />
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Send" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>
