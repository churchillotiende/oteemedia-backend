<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payrolls">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payrolls" />
        </x-slot>
        @can('payrolls.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('payroll.salary-payrolls.edit') }}" />
            </x-slot>
        @endcan
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Batch Name</th>
                <th>Month</th>
                <th>Year</th>
                <th>Gross Total</th>
                <th>Net Total</th>
                <th>Created At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td onclick="window.location='{{ route('payroll.salary-payrolls.show', $record->id) }}'" style="cursor:pointer">{{ $record->record_no_string }}</td>
                        <td>{{ $record->batch_name }}</td>
                        <td>{{ $record->month_string }}</td>
                        <td>{{ $record->year }}</td>
                        <td>{{ number_format($record->gross_total, 2) }}</td>
                        <td>{{ number_format($record->net_total, 2) }}</td>
                        <td>{{ $record->created_at->toDateTimeString() }}</td>
                        <x-data.td-action-dropdown>
                            @can('payrolls.update')
                                <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('payroll.salary-payrolls.show', $record->id) }}" />
                                <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('payroll.salary-payrolls.edit', $record->id) }}" />
                            @endcan
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $records->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
