<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Bank Reconciliation">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Bank Reconciliation" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('reconciliation.edit') }}" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Account</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>System Amount</th>
                <th>Opening Amount</th>
                <th>Closing Amount</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($reconciliations as $reconciliation)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $reconciliation->account_id }}</td>
                        <td>{{ $reconciliation->start_date }}</td>
                        <td>{{ $reconciliation->end_date }}</td>
                        <td>{{ 0 }}</td>
                        <td>{{ 0 }}</td>
                        <td>{{ 0 }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                {{-- <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item"
                                        href="{{ route('reconciliation.edit', $reconciliation->id) }}"><i
                                            class="fa-solid fa-pencil m-r-5"></i> Edit</a>

                                    <a class="dropdown-item"
                                        href="{{ route('reconciliation.view', $reconciliation->id) }}"><i
                                            class="fa-solid fa-eye m-r-5"></i> View</a>

                                    <button class="dropdown-item" wire:click="confirmDelete({{ $reconciliation->id }})"
                                        data-bs-toggle="modal" data-bs-target="#deleteReconciliation"><i
                                            class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div> --}}
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            No Reconciliations were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $reconciliations->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteReconciliation" title="Are you sure you want to delete this record?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
