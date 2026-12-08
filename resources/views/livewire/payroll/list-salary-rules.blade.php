<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Salary Rules">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Salary Rules" />
        </x-slot>
        <x-slot:actions>
            <x-action.button-link href="{{ route('payroll.employee-rules') }}" title="Mapped Employee Rules" />
            <x-action.create-link href="{{ route('payroll.salary-rules.edit') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Amount Type</th>
                <th class="text-end">Amount</th>
                <th>Deducts From</th>
                <th>Updated At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td onclick="window.location='{{ route('payroll.salary-rules.edit', $record->id) }}'" style="cursor: pointer">{{ $record->name }}</td>
                        <td class="text-capitalize">{{ $record->type }}</td>
                        <td class="text-capitalize">{{ $record->amount_type }}</td>
                        <td class="text-capitalize text-end">{{ number_format($record->amount, 2) }}</td>
                        <td class="text-capitalize">{{ $record->deducts_from }}</td>
                        <td>{{ $record->updated_at->toDateTimeString() }}</td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('payroll.salary-rules.edit', $record->id) }}" />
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
