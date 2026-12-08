<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Mapped Employee Salary Rules">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Salary Rules" href="{{ route('payroll.salary-rules') }}" />
            <x-nav.crumbs.active title="Employee Mappings" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('payroll.salary-rules') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 d-flex justify-content-between">
            <div class="col-md-4 col-xl-3">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
            </div>
            <x-action.button text="Save" icon="fa-solid fa-save" wire:click="submit" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Salary Rule</th>
                <th>Type</th>
                <th>Amount Type</th>
                <th class="text-end">Amount</th>
                <th>Cap</th>
                <th>Deduct/Earn From</th>
                <th>Is Taxable</th>
                <th>Active</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->employee->name }}</td>
                        <td>{{ $record->employee->email }}</td>
                        <td class="text-capitalize">{{ $record->salaryRule?->name ?? '' }}</td>
                        <td class="text-capitalize">{{ $record->salaryRule?->type }}</td>
                        <td class="text-capitalize">{{ $record->salaryRule?->amount_type }}</td>
                        <td class="text-capitalize text-end">{{ number_format($record->salaryRule?->amount, 2) }}</td>
                        <td class="text-capitalize text-end">
                            {{ number_format($record->salaryRule?->cap_limit, 2) }}
                        </td>
                        <td class="text-capitalize">{{ $record->salaryRule?->deducts_from }}</td>
                        <td>
                            @if ($record->salaryRule?->is_taxable)
                                <span class="badge bg-inverse-success">
                                    Is Taxable
                                </span>
                            @else
                                <span class="badge bg-inverse-danger">
                                    Not Taxable
                                </span>
                            @endif
                        </td>
                        <td>
                            <x-form.checkbox wire:model="employee_fields.{{ $record->id }}.is_active" />
                        </td>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $records->links() }}
        </x-nav.pagination>

    </x-card.base>

</x-layouts.page>
