<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Requisitions">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Requisition" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('requisition.index') }}" />

            @can('requisitions.approve')
                <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" {{-- wire:click="approveRequisition({{ $requisition->id }})" --}} data-bs-toggle="modal" data-bs-target="#changeRequisitionStatus" />
                {{-- @if ($department == 'procurement' && !$requisition->approved_by_procurement)
                    <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check"
                        wire:click="approveRequisition({{ $requisition->id }})"
                        data-bs-toggle="modal" data-bs-target="#changeRequisitionStatus"
                        />
                @else
                    <x-action.button class="btn-sm" text="Approved" icon="fa-solid fa-check" />
                @endif --}}
                {{-- <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal"
                    data-bs-target="#approveRequisition" /> --}}

                {{-- <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check"
                    wire:click="approveRequisition({{ $requisition->id }})" /> --}}

                {{-- @if ($requisitionApproval->status == 'approved')
                    <x-action.button class="btn-sm" text="Approved" icon="fa-solid fa-check" data-bs-toggle="modal"
                        data-bs-target="#changeRequisitionStatus" />
                @elseif ($requisitionApproval->status == 'rejected')
                    <x-action.button class="btn-sm btn-danger" text="Rejected" icon="fa-solid fa-x" data-bs-toggle="modal"
                        data-bs-target="#changeRequisitionStatus" />
                @elseif ($requisitionApproval->status == '')
                    <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal"
                        data-bs-target="#changeRequisitionStatus" />
                @endif --}}
                {{-- @if ($iTSA)
                    @if ($requisitionApproval->status == 'approved')
                        <x-action.button class="btn-sm" text="Approved" icon="fa-solid fa-check" data-bs-toggle="modal"
                            data-bs-target="#changeRequisitionStatus" />
                    @elseif ($requisitionApproval->status == 'rejected')
                        <x-action.button class="btn-sm btn-danger" text="Rejected" icon="fa-solid fa-x"
                            data-bs-toggle="modal" data-bs-target="#changeRequisitionStatus" />
                    @elseif ($requisitionApproval->status == '')
                        <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal"
                            data-bs-target="#changeRequisitionStatus" />
                    @endif
                @else
                    @if ($iPSA)
                        <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal"
                            data-bs-target="#changeRequisitionStatus" />
                    @endif
                @endif --}}
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Requisition Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->reference_no }}
                        </div>
                    </div>
                    @if ($requisition->travel_id)
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Travel Document
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $requisition->travel?->programme }}
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Priority
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->priority }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Requisition Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Expected Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->expected_delivery_date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->total }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Created on
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->created_at->toDateTimeString() }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Status
                        </div>
                        <div class="col-8 col-md-8 py-2">

                            @if ($requisition->approved_by_directors)
                                <span class="badge bg-inverse-success">Approved</span>
                            @else
                                <span class="badge bg-inverse-warning">Pending</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>
        @if ($requisition->notes)
            <x-card.base>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Notes
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $requisition->notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.base>
        @endif
        <div class="py-2"></div>

        @if ($requisition->items)
            <x-card.base>
                <h4>Requisition Items</h4>
                <x-data.table>
                    <x-slot:thead>
                        <th>#</th>
                        <th>Item </th>
                        <th>description </th>
                        <th>Quantity</th>
                        <th>Market Rate</th>
                    </x-slot>
                    <x-slot:tbody>
                        @forelse ($requisition->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['item'] }}</td>
                                <td>{{ $item['description'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>{{ $item['market_rate'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    No requisition item were found
                                </td>
                            </tr>
                        @endforelse

                    </x-slot:tbody>
                </x-data.table>
            </x-card.base>
            <div class="py-2"></div>
        @endif

        @if ($requisition->travelList)
            <x-card.base>
                <h4>Travel List Items</h4>
                <x-data.table>
                    <x-slot:thead>
                        <th>#</th>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Cost</th>
                    </x-slot>
                    <x-slot:tbody>
                        @forelse ($requisition->travelList as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['travel_item'] }}</td>
                                <td>{{ $item['travel_quantity'] }}</td>
                                <td>{{ $item['cost'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    No travel items were found
                                </td>
                            </tr>
                        @endforelse

                    </x-slot:tbody>
                </x-data.table>
            </x-card.base>
            <div class="py-2"></div>
        @endif

        <x-card.base>
            <h4>Approvals</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>User</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Notes</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($requisition->approvals as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->approvedBy?->first_name }} {{ $item->approvedBy?->surname }}</td>
                            <td>{{ $item->department }}</td>
                            <td rowspan="=2">
                                {{ $item->status }} <br>
                                {{ $item->created_at->toDateTimeString() }}
                            </td>
                            <td>{{ $item->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                This requisition has not been approved.
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
    </main>

    <x-layouts.modal id="changeRequisitionStatus" title="Approve Requisition" size="lg">
        <form class="" wire:submit.prevent="changeRequisitionStatus">
            <div class="row hidden">
                <div class="col-md-12">
                    <x-form.input label="Requisition Id" wire:model="requisitionId" disabled />
                </div>
            </div>
            <br>
            <div class="row">
                <x-form.select label="Status" wire:model="status" name="status">
                    <option value="">Select Status</option>
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                </x-form.select>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="status_notes" name="status_notes" />
                </div>
            </div>
            <br>
            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Submit" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>

{{-- <x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Requisitions">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Accounts / View Requisition" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('requisition.index') }}" />

            @can('requisitions.approve')
                @if ($iTSA)
                    @if ($requisitionApproval->status == 'approved')
                        <x-action.button class="btn-sm" text="Approved" icon="fa-solid fa-check" data-bs-toggle="modal"
                            data-bs-target="#changeRequisitionStatus" />
                    @elseif ($requisitionApproval->status == 'rejected')
                        <x-action.button class="btn-sm btn-danger" text="Rejected" icon="fa-solid fa-x"
                            data-bs-toggle="modal" data-bs-target="#changeRequisitionStatus" />
                    @elseif ($requisitionApproval->status == '')
                        <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal"
                            data-bs-target="#changeRequisitionStatus" />
                    @endif
                @else
                    @if ($iPSA)
                        <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal"
                            data-bs-target="#changeRequisitionStatus" />
                    @endif
                @endif

            @endcan
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Requisition Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->reference_no }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Priority
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->priority }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Requisition Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Expected Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->expected_delivery_date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->total }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Status
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $requisition->total }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>
        @if ($requisition->notes)
            <x-card.base>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Notes
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $requisition->notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.base>
        @endif
        <div class="py-2"></div>

        <x-card.base>
            <h4>Requisition Items</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Item </th>
                    <th>description </th>
                    <th>Quantity</th>
                    <th>Market Rate</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($requisition->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['item'] }}</td>
                            <td>{{ $item['description'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ $item['market_rate'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                No requisition item were found
                            </td>
                        </tr>
                    @endforelse

                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <h4>Approvals</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>Stage</th>
                    <th>Status</th>
                    <th>By</th>
                    <th>Comments</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($requisition->approvals as $item)
                        <tr>
                            <td>{{ $item->stage }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->approvedBy?->first_name }} {{ $item->approvedBy?->surname }}</td>
                            <td>{{ $item->status_notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                This requisition has not been approved.
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
    </main>

    <x-layouts.modal id="changeRequisitionStatus" title="Approve Requisition" size="lg">
        <form class="" wire:submit.prevent="changeRequisitionStatus">
            <div class="row hidden">
                <div class="col-md-12">
                    <x-form.input label="Requisition Id" wire:model="requisitionId" disabled />
                </div>
            </div>
            <br>
            <div class="row">
                <x-form.select label="Status" wire:model="status" name="status">
                    <option value="">Select Status</option>
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                </x-form.select>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="status_notes" name="status_notes" />
                </div>
            </div>
            <br>
            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Submit" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page> --}}
