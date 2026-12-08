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

    <x-card.base>

        <div class="row">

            <div class="col-md-4" style="margin-bottom:20px">
                <div style="padding-top: 10px;">
                    <x-action.button wire:click.prevent="getExcel()" text="Generate Payroll" type="submit" />
                </div>
            </div>

            <x-data.table>
                <x-slot:thead>
                    <th>ID</th>
                    <th>Employee Name</th>
                    <th>Job Title</th>
                    <th>Gross Pay</th>
                    <th>PAYE</th>
                    <th>Housing Levy</th>
                    <th>NSSF (Tier 1)</th>
                    <th>Voluntary NSSF</th>
                    <th>NHIF</th>
                    <th>Pension</th>
                    <th>Lunch Contribution</th>
                    <th>Welfare Contributions</th>
                    <th>Welfare Maintenance</th>
                    <th>Loan Repayment </th>
                    <th>HELB</th>
                    <th>SACCO Contribution</th>
                    <th>Total Deductions</th>
                    <th>Net Pay</th>
                </x-slot>

                <x-slot:tbody>
                    @if ($payrollData)
                        @foreach ($payrollData as $record)
                            <tr>
                                <td>{{ $record->id }}</td>
                                <td>{{ $record->employee_name }}</td>
                                <td>{{ $record->job_title }}</td>
                                <td>{{ $record->gross_salary }}</td>
                                <td>{{ $record->payee_amount }}</td>
                                <td>{{ $record->housing_levy }}</td>
                                <td>{{ $record->nssf_amount }}</td>
                                <td>{{ $record->voluntary_nssf }}</td>
                                <td>{{ $record->nhif_amount }}</td>
                                <td>{{ $record->pension }}</td>
                                <td>0.0</td>
                                <td>0.0</td>
                                <td>0.0</td>
                                <td>0.0</td>
                            </tr>
                        @endforeach
                    @endif
                </x-slot:tbody>

            </x-data.table>
    </x-card.base>
    </x-layouts.page-header>
