<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Categories">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Categories" />
        </x-slot>
        <x-slot:actions>
            @can('knowledgebase_categories.create')
                <x-action.create-link href="{{ route('knowledgebase.categories.edit') }}" />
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
                <th>Name</th>
                <th>Created At</th>
                <th>Updated At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->name }}</td>
                        <td>{{ $record->created_at->toDateTimeString() }}</td>
                        <td>{{ $record->updated_at->toDateTimeString() }}</td>
                        <x-data.td-action-dropdown>
                            @can('knowledgebase_categories.update')
                                <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('knowledgebase.categories.edit', $record->id) }}" />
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
