<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Purchase Orders">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Purchase Orders" />
        </x-slot>
        <x-slot:actions>

        </x-slot>

    </x-layouts.page-header>
    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Order No.</th>
                <th>Supplier</th>
                <th>Order Date</th>
                <th>Due Date</th>
                <th>Amount</th>
                {{-- <th>Status</th> --}}
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($purchaseOrders as $purchaseOrder)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $purchaseOrder->reference_no }}</td>
                        <td>{{ $purchaseOrder->supplier?->name }}</td>
                        <td>{{ $purchaseOrder->order_date }}</td>
                        <td>{{ $purchaseOrder->due_date }}</td>
                        <td>{{ $purchaseOrder->total_amount }}</td>
                        {{-- <td>{{ 'Partial Delivery' }}</td> --}}
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    {{-- @can('purchase_orders.update')
                                        <a class="dropdown-item"
                                            href="{{ route('purchase-order.edit', $purchaseOrder->id) }}"><i
                                                class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan --}}
                                    @can('purchase_orders.view')
                                        <a class="dropdown-item" href="{{ route('director-purchase-orders.view', $purchaseOrder->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    {{-- @can('purchase_orders.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $purchaseOrder->id }})"
                                            data-bs-toggle="modal" data-bs-target="#deletePurchaseOrder"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan --}}
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            No purchase orders were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>
    </x-card.base>
    <x-layouts.modal id="deletePurchaseOrder" title="Are you sure you want to delete the purchase order?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
