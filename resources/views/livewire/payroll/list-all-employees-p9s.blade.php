<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employee P9 Forms">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employee P9 Forms" />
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
                <th>Email</th>
                <th>Birth Day</th>
                <th>Join Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td onclick="window.location='{{ route('payroll.salary-payrolls.p9s.show', $record->id) }}'" style="cursor:pointer">{{ $record->name }}</td>
                        <td>{{ $record->email }}</td>
                        <td>{{ $record->birthDate }}</td>
                        <td>{{ $record->created_at }}</td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-eye" title="View P9" href="{{ route('payroll.salary-payrolls.p9s.show', $record->id) }}" />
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
