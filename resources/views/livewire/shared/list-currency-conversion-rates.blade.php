<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Currency Conversion">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Currency Conversion" />
        </x-slot>
        {{-- @can('currency-conversion-rates.edit') --}}
        <x-slot:actions>
            <x-action.create-link href="{{ route('currency-conversion-rates.edit') }}" />
        </x-slot>
        {{-- @endcan --}}
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Currency From</th>
                <th>Currency To</th>
                <th>Rate</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($rates as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->currency_from }}</td>
                        <td>{{ $record->currency_to }}</td>
                        <td>{{ $record->conversion_rate }}</td>
                        <x-data.td-action-dropdown>
                            @can('currency_conversion_rates.update')
                                <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('currency-conversion-rates.edit', $record->id) }}" />
                            @endcan
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $rates->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
