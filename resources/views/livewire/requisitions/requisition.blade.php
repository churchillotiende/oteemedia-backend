<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Requisitions">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Requisition" />
        </x-slot>
        <x-slot:actions>
            @can('requisitions.create')
                <a class="btn btn-sm btn-primary" href="{{ route('requisition.edit') }}">New Requisition</a>
            @endcan
            @can('imprests.create')
                <a class="btn btn-sm btn-primary" href="{{ route('imprest.edit') }}">New Imprest</a>
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="searchRequisition" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Reference No</th>
                <th>Requested By</th>
                <th>Requested on</th>
                <th>Expected on</th>
                <th>Amount</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($requisitions as $requisition)
                    <tr>
                        <td>{{ $requisition->id }}</td>
                        <td onclick="window.location='{{ route('requisition.view', $requisition->id) }}'" style="cursor:pointer">{{ $requisition->reference_no }}</td>
                        <td>{{ $requisition->requestedBy?->first_name }} {{ $requisition->requestedBy?->surname }}</td>
                        <td>{{ $requisition->date }}</td>
                        <td>{{ $requisition->expected_delivery_date }}</td>
                        <td>{{ numberFormat($requisition->total) }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @if (!$requisition->approved_by_directors && !$requisition->approved_by_procurement && !$requisition->approved_by_accounts)
                                        @can('requisitions.update')
                                            <a class="dropdown-item" href="{{ route('requisition.edit', $requisition->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                        @endcan
                                    @endif
                                    @can('requisitions.view')
                                        <a class="dropdown-item" href="{{ route('requisition.view', $requisition->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('requisitions.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $requisition->id }})" data-bs-toggle="modal" data-bs-target="#deleteRequisition"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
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
    <br>

    <x-card.base>
        <div class="mt-2 mb-3">
            <h4>Imprests</h4>
        </div>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="searchImprests" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Reference No</th>
                <th>Requested By</th>
                <th>Requested on</th>
                <th>Expected on</th>
                <th>Amount</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($imprests as $imprest)
                    <tr>
                        <td>{{ $imprest->id }}</td>
                        <td onclick="window.location='{{ route('imprest.edit', $imprest->id) }}'" style="cursor: pointer">{{ $imprest->reference_no }}</td>
                        <td>{{ $imprest->requestedBy?->first_name }} {{ $imprest->requestedBy?->surname }}</td>
                        <td>{{ $imprest->date }}</td>
                        <td>{{ $imprest->expected_delivery_date }}</td>
                        <td>{{ numberFormat($imprest->total) }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('requisitions.update')
                                        <a class="dropdown-item" href="{{ route('imprest.edit', $imprest->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('requisitions.delete')
                                        <button class="dropdown-item" wire:click="confirmDeleteImprest({{ $imprest->id }})" data-bs-toggle="modal" data-bs-target="#deleteImprest"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            No imprests were found
                        </td>
                    </tr>
                @endforelse

            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $imprests->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deleteRequisition" title="Are you sure you want to delete the requisition?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
    <x-layouts.modal id="deleteImprest" title="Are you sure you want to delete the imprest?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="deleteImprest" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
