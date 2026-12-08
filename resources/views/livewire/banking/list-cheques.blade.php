<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Cheques">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Cheques" />
        </x-slot>
        <x-slot:actions>
            @can('policies.create')
                <x-action.create-link href="{{ route('cheque.edit') }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Title</th>
                <th>Payment Reference</th>
                <th>Description</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($cheques as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record?->title }}</td>
                        <td>{{ $record?->payment?->reference_number }}</td>
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{!! nl2br(substr($record->description, 0, 400)) !!}... </td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('cheque.show', $record->id) }}" />
                            @can('policies.update')
                                <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('cheque.edit', $record->id) }}" />
                            @endcan
                        </x-data.td-action-dropdown>

                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{-- {{ $cheques->links() }} --}}
        </x-nav.pagination>

    </x-card.base>

</x-layouts.page>
