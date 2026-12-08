<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="P9">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="view P9" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printEmployeeP9Form({{ $staff->id }})" />
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal" />

            <x-action.back-link href="{{ route('salaries') }}" title="Back" />

        </x-slot>

    </x-layouts.page-header>

    @if (!empty($staff->payrollData))

        <x-card.base>

            <div class="card">
                <div class="card-body">
                    <div class="col-sm-6 mx-auto text-center">
                        <img src="data:image/png;base64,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"
                            class="inv-logo" alt="Logo" />
                    </div>
                    <h6 class="payslip-title">
                        Domestic Taxes Department
                    </h6>
                    <h6 class="payslip-title">
                        Tax Deduction Card Year, 2024
                    </h6>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            Employer's Name: {{ $staff->name }}{{ $staff->surname }} <br />
                            Employee's Main Name: {{ $staff->name }}<br />
                            Employee's Other Name: {{ $staff->surname }}
                        </div>
                        <div class="col-md-6">
                            <span class="float-end">Employer's Pin :
                                <input /><span>
                                    <br />
                                    <span class="float-end">Employee's Pin :<input value="{{ $staff->statutory?->kra_pin }}" /><span>
                        </div>
                    </div>
                    <div class="row">
                        <x-data.table>
                            <x-slot:thead>
                                <th class="p9-th">
                                    Month
                                </th>
                                <th class="p9-th">
                                    Basic Salary <br />
                                    A
                                </th>
                                <th>
                                    Benefits Non-Cash <br />
                                    B
                                </th>
                                <th>
                                    Value of Quarters <br /> C
                                </th>
                                <th>
                                    Total Gross Pay <br />
                                    D
                                </th>
                                <th>
                                    Defined Contribution <br />
                                    Retirement Scheme
                                    <br /> E
                                    <br /><span class="ml-2" style="margin-right:15px">E1(30% of A)</span>
                                    <span class="ml-2" style="margin-right:15px">E2 Actual</span> <span class="ml-2" style="margin-right:15px">E3 Fixed</span>
                                </th>
                                <th>
                                    Owner Occupied Interest
                                    <br /> F
                                    <br /> Amount of Interest
                                </th>
                                <th>
                                    Retirement Contribution &
                                    <br />
                                    Owner Occupied Interest
                                    <br /> G
                                    <br />The lowest of E added to F
                                </th>
                                <th>
                                    Chargable Pay
                                    <br /> H
                                </th>
                                <th>
                                    Tax Charged
                                    <br /> I
                                </th>
                                <th>
                                    Personal Relief
                                    <br /> J
                                </th>
                                <th>
                                    Insurance Relief
                                    <br /> K
                                </th>
                                <th>
                                    PAYE Tax(J-K)
                                    <br /> L
                                </th>
                            </x-slot>
                            <x-slot:tbody>
                                @foreach ($staff->payrollData as $data)
                                    <tr>
                                        <td>{{ $data->month }}</td>
                                        <td>{{ $data->basic_salary }}</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>{{ $data->gross_salary }}</td>
                                        <td><span class="ml-2" style="margin-right:65px">-</span> <span class="ml-2"
                                                style="margin-right:65px">{{ $data->employee_contribution }}</span>
                                            <span class="ml-2" style="margin-right:15px">{{ $data->nssf_amount }}</span>
                                        </td>
                                        <td>-</td>
                                        <td>{{ $data->employee_contribution }}</td>
                                        <td>{{ $data->taxable_pay }}</td>
                                        <td>-</td>
                                        <td>{{ $data->tax_relief }}</td>
                                        <td>-</td>
                                        <td>{{ $data->payee_amount }}</td>
                                    </tr>
                                @endforeach
                            </x-slot:tbody>
                        </x-data.table>
                    </div>
                    <span class="mt-3" style="display:flex;justify-content:space-between;">
                        <h5 class="mb-2"><strong>To be Completed by the employer at the end of the year</strong></h5>
                        <h5 class="mb-2"></h5>
                    </span>
                    <div class="" style="display:flex;justify-content:space-between;border-bottom:1px solid">

                        <div class="">
                            <span class="mt-3" style="display:flex;justify-content:space-between;">
                                <h5 class="mb-2"><strong>TOTAL CHARGABLE PAY (COL,H) Kshs.............</strong></h5>
                                <h5 class="mb-2" style="color:#00c5fb">{{ $total_chargable_pay }}</h5>
                            </span>
                        </div>

                        <div class="">
                            <span class="mt-3" style="display:flex;justify-content:space-between;">
                                <h5 class="mb-2" style="margin-right:10px"><strong>TOTAL TAX (COL,L) Kshs</strong>
                                </h5>
                                <h5 class="mb-2" style="color:#00c5fb">{{ $total_tax }}</h5>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>

    @endif
    </div>
    <x-layouts.modal id="sendEmailModal" title="Send P9 form via Mail" size="md">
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
