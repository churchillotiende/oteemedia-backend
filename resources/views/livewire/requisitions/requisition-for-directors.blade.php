<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Requisitions">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Accounts/Requisitions" />
        </x-slot>
        <x-slot:actions>
            {{-- @can('requisitions.create')
                <x-action.create-link href="{{ route('requisition.edit') }}" />
            @endcan --}}
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Reference No</th>
                <th>Requested By</th>
                <th>Requested on</th>
                <th>Expected on</th>
                <th>Amount</th>
                <th>Priority</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($requisitions as $requisition)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $requisition->reference_no }}</td>
                        <td>{{ $requisition->requestedBy?->first_name }} {{ $requisition->requestedBy?->surname }}</td>
                        <td>{{ $requisition->date }}</td>
                        <td>{{ $requisition->expected_delivery_date }}</td>
                        <td>{{ $requisition->total }}</td>
                        <td>
                            @if ($requisition->priority == 'high')
                                <span class="badge bg-inverse-danger">high</span>
                            @elseif($requisition->priority == 'medium')
                                <span class="badge bg-inverse-warning">medium</span>
                            @elseif($requisition->priority == 'low')
                                <span class="badge bg-inverse-success">low</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    {{-- @can('requisitions.update')
                                        <a class="dropdown-item" href="{{ route('requisition.edit', $requisition->id) }}"><i
                                                class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan --}}
                                    @can('requisitions.view')
                                        <a class="dropdown-item" href="{{ route('account-requisition.view', $requisition->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    {{-- @can('requisitions.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $requisition->id }})"
                                            data-bs-toggle="modal" data-bs-target="#deleteRequisition"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan --}}
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No requisitions were found
                        </td>
                    </tr>
                @endforelse

            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $requisitions->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deleteRequisition" title="Are you sure you want to delete the requisition?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
