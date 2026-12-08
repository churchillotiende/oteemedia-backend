<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Proposals">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Proposals" />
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
                <th>Thematic Area</th>
                <th>Partner</th>
                <th>Template</th>
                <th>Status</th>
                <th>Created At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td onclick="window.location='{{ route('proposals.show', $record->id) }}'" style="cursor: pointer">{{ $record->title }}</td>
                        <td>{{ $record->thematicArea?->title ?? '-' }}</td>
                        <td>{{ $record->partner?->name ?? '-' }}</td>
                        <td>{{ $record->template->name }}</td>
                        <td>
                            @if ($record->deactivated_at)
                                <span class="badge bg-inverse-danger">disabled</span>
                            @else
                                <span class="badge bg-inverse-success">active</span>
                            @endif
                        </td>
                        <td>{{ $record->created_at->toDateTimeString() }}</td>
                        <x-data.td-action-dropdown>
                            @can('proposals.update')
                                <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('proposals.show', $record->id) }}" />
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
