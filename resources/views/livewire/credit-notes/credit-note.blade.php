<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Credit Notes">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Credit Notes" />
        </x-slot>
        <x-slot:actions>
            @can('credit_notes.create')
                <x-action.create-link href="{{ route('credit-note.edit') }}" />
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>CNote No</th>
                <th>Client</th>
                <th>Invoice</th>
                <th>Amount</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($creditNotes as $creditNote)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $creditNote->reference_number }}</td>
                        <td>{{ $creditNote->client?->name }}</td>
                        <td>{{ $creditNote->invoice?->reference_number }}</td>
                        <td>{{ $creditNote->amount }}</td>
                        <td>{{ $creditNote->date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    @can('credit_notes.update')
                                        <a class="dropdown-item" href="{{ route('credit-note.edit', $creditNote->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('credit_notes.view')
                                        <a class="dropdown-item" href="{{ route('credit-note.view', $creditNote->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('credit_notes.update')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $creditNote->id }})" data-bs-toggle="modal" data-bs-target="#deleteCreditNote"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No Credit Notes were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $creditNotes->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deleteCreditNote" title="Are you sure you want to delete the credit note?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
