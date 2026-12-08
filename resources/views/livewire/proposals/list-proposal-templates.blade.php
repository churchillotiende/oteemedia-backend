<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Proposal Templates">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Proposal Templates" />
        </x-slot>
        @can('proposal_templates.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('proposals.templates.edit') }}" />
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
                <th>Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Created At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td onclick="window.location='{{ route('proposals.templates.show', $record->id) }}'" style="cursor: pointer">{{ $record->name }}</td>
                        <td>{{ $record->start_date->toDateTimeString() }}</td>
                        <td>{{ $record->end_date->toDateTimeString() }}</td>
                        <td>
                            @if ($record->deactivated_at)
                                <span class="badge bg-inverse-danger">disabled</span>
                            @else
                                <span class="badge bg-inverse-success">active</span>
                            @endif
                        </td>
                        <td>{{ $record->created_at->toDateTimeString() }}</td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('proposals.templates.show', $record->id) }}" />
                            @can('proposal_templates.update')
                                <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('proposals.templates.edit', $record->id) }}" />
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
