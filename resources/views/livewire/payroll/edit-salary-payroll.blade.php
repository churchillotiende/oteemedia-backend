<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $payroll?->record_no_string ?? 'Create Payroll' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Payroll" href="{{ route('payroll.salary-payrolls') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('payroll.salary-payrolls') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">
        <x-card.base>
            <div class="row g-2">
                <div class="col-12 col-md-6">
                    <x-form.select label="Month*" placeholder="Month" wire:model="month" name="month">
                        <option value="" selected disabled>--Select Month</option>
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </x-form.select>
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input label="Year*" placeholder="Year" wire:model="year" name="year" />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <x-data.table>
                <x-slot:thead>
                    <th>Employee Name</th>
                    <th>Employee ID</th>
                    <th>Basic Salary</th>
                    <th>Gross Pay</th>
                    <th>NSSF</th>
                    <th>NHIF</th>
                    <th>PAYE</th>
                    <th>Untaxable Pay</th>
                </x-slot>

                <x-slot:tbody>
                    @foreach ($this->employees as $employee)
                        <tr>
                            <td>{{ $employee['name'] }}</td>
                            <td>{{ $employee['id'] }}</td>
                            <td>{{ number_format($employee['basic_salary'], 2) }}</td>
                            <td>{{ number_format($employee['taxable_earnings'], 2) }}</td>
                            <td>
                                @if ($employee['has_nssf'])
                                    <span class="badge bg-inverse-success">Active</span>
                                @else
                                    <span class="badge bg-inverse-warning">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if ($employee['has_nhif'])
                                    <span class="badge bg-inverse-success">Active</span>
                                @else
                                    <span class="badge bg-inverse-warning">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if ($employee['has_paye'])
                                    <span class="badge bg-inverse-success">Active</span>
                                @else
                                    <span class="badge bg-inverse-warning">Inactive</span>
                                @endif
                            </td>
                            <td>{{ number_format($employee['untaxable_earnings'], 2) }}</td>
                        </tr>
                    @endforeach
                </x-slot:tbody>

            </x-data.table>
        </x-card.base>

        @canany(['payrolls.create', 'payrolls.update'])
            <x-card.base>
                @if ($payroll_id && $status == 'pending')
                    <x-action.button text="Close Payroll" type="button" wire:click="close_payroll" />
                @endif

                <x-action.button text="Generate Payroll" type="submit" :disabled="$status == 'closed'" />
            </x-card.base>
        @endcanany
    </form>
</x-layouts.page>
