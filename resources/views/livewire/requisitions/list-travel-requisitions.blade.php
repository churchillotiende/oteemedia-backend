<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Travel Requisitions">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Travel Requisitions" />
        </x-slot>
        <x-slot:actions>
            @can('travel_requisitions.create')
                <x-action.create-link href="{{ route('travel-requisition.edit') }}" />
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
                <th>Reference No</th>
                <th>Requested By</th>
                <th>Requested on</th>
                <th>Hotel Name</th>
                <th>Country</th>
                <th>Amount</th>

                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($requisitions as $requisition)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><a style="color:#0d6efd" href="{{ route('travel-requisition.view', $requisition->id) }}">{{ $requisition->travel->reference_no }}</a>
                        </td>
                        <td>{{ $requisition->user?->first_name }} {{ $requisition->user?->surname }}</td>
                        <td>{{ $requisition->departure_date }}</td>
                        <td>{{ $requisition->hotel_name }}</td>
                        <td>
                            @php
                                $country = \App\Models\Country::findOrFail($requisition->country_id);
                            @endphp
                            {{ $country->name }}
                        </td>
                        <td>{{ numberFormat($requisition->total) }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @if (!$requisition->approved_by_directors && !$requisition->approved_by_procurement && !$requisition->approved_by_accounts)
                                        @can('requisitions.update')
                                            <a class="dropdown-item" href="{{ route('travel-requisition.edit', $requisition->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                        @endcan
                                    @endif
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
    <x-layouts.modal id="deleteRequisition" title="Are you sure you want to delete the requisition?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
