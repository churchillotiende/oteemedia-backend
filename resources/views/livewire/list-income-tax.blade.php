<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payee Setting">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payee Setting" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('income-tax-settings') }}" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>First Threshold Band</th>
                <th>Second Threshold Band</th>
                <th>Third Threshold Band</th>
                <th>Fourth Threshold Band</th>
                <th>Created At</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->first_band_threshold }}</td>
                        <td>{{ $record->second_band_threshold }}</td>
                        <td>{{ $record->third_band_threshold }}</td>
                        <td>{{ $record->fourth_band_threshold }}</td>

                        <td>{{ $record->created_at->toDateTimeString() }}</td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('edit.income-taxes', $record->id) }}" />
                            <button class="dropdown-item" wire:click="delete({{ $record->id }})"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $records->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deletePayee" title="Are you sure you want to delete the Payee?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>
</x-layouts.page>
