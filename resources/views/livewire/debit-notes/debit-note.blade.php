<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Debit Notes">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Debit Notes" />
        </x-slot>
        <x-slot:actions>
            @can('debit_notes.create')
                <x-action.create-link href="{{ route('debit-note.edit') }}" />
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
                <th>DNote No</th>
                <th>Supplier</th>
                <th>Invoice</th>
                <th>Amount</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($debitNotes as $debitNote)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $debitNote->reference_number }}</td>
                        <td>{{ $debitNote->supplier?->name }}</td>
                        <td>{{ $debitNote->invoice?->reference_number }}</td>
                        <td>{{ $debitNote->amount }}</td>
                        <td>{{ $debitNote->date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('debit_notes.update')
                                        <a class="dropdown-item" href="{{ route('debit-note.edit', $debitNote->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('debit_notes.view')
                                        <a class="dropdown-item" href="{{ route('debit-note.view', $debitNote->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('debit_notes.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $debitNote->id }})"><i class="fa-regular fa-trash-can m-r-5" data-bs-toggle="modal"
                                                data-bs-target="#deleteDebitNote"></i> Delete</button>
                                    @endcan

                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No Debit Notes were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $debitNotes->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deleteDebitNote" title="Are you sure you want to delete the debit note?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
