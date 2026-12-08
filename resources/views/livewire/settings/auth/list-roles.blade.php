<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Roles">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Roles" />
        </x-slot>

        @can('roles.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('settings.roles.edit') }}" />
            </x-slot>
        @endcan
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>Id</th>
                <th>Name</th>
                <th>Created At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->name }}</td>
                        <td>{{ $record->created_at->toDateTimeString() }}</td>
                        <x-data.td-action-dropdown>
                            @can('roles.update')
                                <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('settings.roles.edit', $record->id) }}" />
                                @if (!$record->is_read_only)
                                    <x-data.td-action-delete wire:click="selectRecordToDelete({{ $record->id }})" />
                                @endif
                            @endcan
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-layouts.modal id="deleteRecordModal" title="Delete Record #{{ $recordToDelete }}?">
            Proceed? This operation is irreversible.
            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" outline="1" data-bs-dismiss="modal" wire:click="cancelDeletion" />
                <x-action.button color="danger" text="Delete" data-bs-dismiss="modal" wire:click="deleteRecord" />
            </div>
        </x-layouts.modal>

        <x-nav.pagination>
            {{ $records->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
