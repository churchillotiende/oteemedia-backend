<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="P9 Form: {{ $employee->name }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="P9 Forms" href="{{ route('payroll.salary-payrolls.p9s') }}" />
            <x-nav.crumbs.active title="#{{ $employee->id }}" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('payroll.salary-payrolls.p9s') }}" />
            <x-action.export-link href="{{ route('payroll.salary-payrolls.p9s.show.pdf', ['employee' => $employee, 'year' => $year]) }}" title="PDF" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-2 mb-2">
            <div class="col-12 col-md-2">
                <x-form.input label="Year" placeholder="Year" wire:model.live.debounce.750ms="year" />
            </div>
        </div>
        <div class="table-responsive table-bordered">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th></th>
                        <th class="text-end">Basic Salary</th>
                        <th class="text-end text-danger">Benefits Non-Cash**</th>
                        <th class="text-end text-danger">Value of Quarters**</th>
                        <th class="text-end">Total Gross Pay</th>
                        <th colspan="3">
                            <div class="d-flex flex-column text-end text-danger">
                                <div>Defined Contribution Retirement Scheme**</div>
                                <div>E</div>
                            </div>
                        </th>
                        <th class="text-end text-danger">Owner Occupied Interest**</th>
                        <th class="text-end text-danger">Retirement Contribution and Owner Occupied Interest**</th>
                        <th class="text-end">Chargable Pay</th>
                        <th class="text-end">Tax Charged</th>
                        <th class="text-end">Personal Relief</th>
                        <th class="text-end">Insurance Relief</th>
                        <th class="text-end">PAYE Tax(J-K)</th>
                    </tr>
                    <tr>
                        <th>Month</th>
                        <th class="text-end">A</th>
                        <th class="text-end">B</th>
                        <th class="text-end">C</th>
                        <th class="text-end">D</th>
                        <th class="text-end">E1(30% of A)</th>
                        <th class="text-end">E2 Actual</th>
                        <th class="text-end">E3 Fixed</th>
                        <th class="text-end">
                            <div class="d-flex flex-column text-end">
                                <div>F</div>
                                <div>Amount of Interest</div>
                            </div>
                        </th>
                        <th class="text-end">
                            <div class="d-flex flex-column text-end">
                                <div>G</div>
                                <div>The lowest of E added to F</div>
                            </div>
                        </th>
                        <th class="text-end">H</th>
                        <th class="text-end">I</th>
                        <th class="text-end">J</th>
                        <th class="text-end">K</th>
                        <th class="text-end">L</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($records as $payslip)
                        <tr>
                            <td>{{ $payslip->payroll->month_string }}</td>
                            <td class="text-end">{{ number_format($payslip->basic_salary, 2) }}</td>
                            <td class="text-end">0</td>
                            <td class="text-end">0</td>
                            <td class="text-end">{{ number_format($payslip->gross_salary, 2) }}</td>
                            <td class="text-end">0</td>
                            <td class="text-end">0</td>
                            <td class="text-end">0</td>
                            <td class="text-end">0</td>
                            <td class="text-end">0</td>
                            <td class="text-end">{{ number_format($payslip->taxable_salary, 2) }}</td>
                            <td class="text-end">{{ number_format($payslip->gross_income_tax, 2) }}</td>
                            <td class="text-end">{{ number_format($payslip->personal_relief, 2) }}</td>
                            <td class="text-end">{{ number_format($payslip->insurance_relief, 2) }}</td>
                            <td class="text-end">{{ number_format($payslip->net_income_tax, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </x-card.base>

</x-layouts.page>
