<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Purchase Order">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Purchase Order" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('purchase-orders.index') }}" />
            {{-- <x-action.button text="Make Payment" icon="fa-solid fa-dollar" data-bs-toggle="modal"
                data-bs-target="#payPurchaseOrder" /> --}}
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printPurchaseOrder({{ $purchaseOrder->id }})" />
            {{-- <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check"
                wire:click="approvePurchaseOrder({{ $purchaseOrder->id }})" /> --}}

            {{-- @can('purchase_orders.approve')
                <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" data-bs-toggle="modal"
                    data-bs-target="#changePurchaseOrderStatus" />
            @endcan --}}

            @can('purchase_orders.approve')
                <x-action.button class="btn-sm" text="To Expense" wire:click="convertToExpense" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <h4>Details</h4>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Purchase Order Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->reference_no }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Supplier
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->supplier->name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Purchase Order Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->order_date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Due Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->due_date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->tax }}%
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax Type
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->tax_type }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Created On
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->created_at->toDateTimeString() }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Status
                        </div>
                        <div class="col-8 col-md-8 py-2">

                            @if ($purchaseOrder->approved_by_directors)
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
        @if ($purchaseOrder->notes)
            <x-card.base>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Notes
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $purchaseOrder->notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.base>
        @endif
        <div class="py-2"></div>

        <x-card.base>
            <h4>Purchase Order Items</h4>

            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Sub Total</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($purchaseOrder->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['item'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ $item['rate'] }}</td>
                            <td>{{ $item['amount'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                No items were found
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>

        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Sub Total
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->subtotal }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->tax_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Total Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $purchaseOrder->total_amount }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>

        {{-- <x-card.base>
            <h4>Approvals</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Approved By </th>
                    <th>Approved at</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($purchaseOrder->approvals as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->approvedBy?->first_name }} {{ $item->approvedBy?->surname }}</td>
                            <td>{{ $item->created_at->toDateTimeString() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                This Purchase Order has not been approved.
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base> --}}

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
                    @forelse ($purchaseOrder->approvals as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->approvedBy?->first_name }} {{ $item->approvedBy?->surname }}</td>
                            <td>{{ $item->department }}</td>
                            <td>
                                @if ($item->status == 'approved')
                                    <span class="badge bg-inverse-success">approved
                                        {{ $item->created_at->toDateTimeString() }} </span>
                                @elseif($item->status == 'approved')
                                    <span class="badge bg-inverse-danger">rejected
                                        {{ $item->created_at->toDateTimeString() }}</span>
                                @endif
                            </td>
                            <td>{{ $item->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                This purchase order has not been approved.
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
    </main>

    <x-layouts.modal id="changePurchaseOrderStatus" title="Approve Purchase Order" size="lg">
        <form class="" wire:submit.prevent="changePurchaseOrderStatus">
            <div class="row hidden">
                <div class="col-md-12">
                    <x-form.input label="Purchase Order Id" wire:model="purchaseOrderId" disabled />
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

    <x-layouts.modal id="paypurchaseOrder" title="Add Payment for purchaseOrder" size="lg">
        <form class="" wire:submit.prevent="paypurchaseOrder">
            <div class="row">
                <div class="col-md-12">
                    <x-form.input label="purchaseOrder Id" wire:model="purchaseOrderId" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.input type="number" label="Amount" wire:model="amount" required />

                </div>
                <div class="col-md-6">
                    <x-form.input type="date" label="Date" wire:model="payment_date" required />
                </div>
            </div>
            <br>
            <div class="row">
                <x-form.select label="Payment Method" wire:model="payment_method">
                    <option value="">Select payment method</option>
                    <option value="other">OTHER</option>
                    <option value="mpesa">MPESA</option>
                    <option value="cheque">CHEQUE</option>
                    <option value="bank-transfer">BANK TRANSFER</option>
                </x-form.select>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.input label="Receipt Number" wire:model="receipt_no" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" />
                </div>
            </div>
            <br>
            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Pay" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>
