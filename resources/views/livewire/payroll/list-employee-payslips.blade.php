<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Pay Slips">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Payrolls" href="{{ route('payroll.salary-payrolls') }}" />
            <x-nav.crumbs.active title="Pay Slips" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>ID </th>
                <th>Payroll No</th>
                <th>Employee Name</th>
                <th scope="col" class="text-end">Gross Pay</th>
                <th scope="col" class="text-end">Taxable Pay</th>
                <th scope="col" class="text-end">NSSF</th>
                <th scope="col" class="text-end">Gross Income Tax</th>
                <th scope="col" class="text-end">Insurance Relief</th>
                <th scope="col" class="text-end">Personal Relief</th>
                <th scope="col" class="text-end">PAYE</th>
                <th scope="col" class="text-end">NHIF</th>
                <th scope="col" class="text-end">Net Pay</th>
                <th>Actions</th>
            </x-slot>

            <x-slot:tbody>
                @foreach ($records as $payslip)
                    <tr>
                        <td>{{ $payslip->id }}</td>
                        <td>{{ $payslip->payroll->record_no_string }}</td>
                        <td>{{ $payslip->employee->name }}</td>
                        <td class="text-end">{{ number_format($payslip->gross_salary, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->taxable_salary, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->nssf, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->gross_income_tax, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->insurance_relief, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->personal_relief, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->net_income_tax, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->nhif, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->net_salary, 2) }}</td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-download-link href="{{ route('payroll.salary-payrolls.payslips.pdf', $payslip->id) }}" />
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach
            </x-slot:tbody>

        </x-data.table>
    </x-card.base>

    <x-nav.pagination>
        {{ $records->links() }}
    </x-nav.pagination>

</x-layouts.page>
