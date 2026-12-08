{{-- Withheld amount is substracted from the total amount --}}
<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Invoice Payments">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Invoices" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div class="row">
            <div class="col-md-3">
                <x-form.input label="Search" wire:model.live.debounce.750ms="search" placeholder="Type to search" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Filter by supplier" wire:model.live.debounce.750ms="supplier_id">
                    <x-slot:slot>
                        <option>-- Select Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </x-slot>
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="Start Date" wire:model.live="startDate" name="startDate" type="date" />
            </div>

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="End Date" wire:model.live="endDate" name="endDate" type="date" />
            </div>
        </div>
        <div class="py-2"></div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Invoice No</th>
                <th>supplier</th>
                <th>Date</th>
                <th>Status</th>
                <th>Total Amount</th>
                <th>Withheld Amount</th>
                <th>Amount Paid</th>
                <th>Balance</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($invoices as $invoice)
                    <tr onClick="window.location='{{ route('invoice.view', $invoice->id) }}'" style="cursor: pointer;">
                        <td>{{ $loop->iteration }}</td>
                        <td><a href="{{ route('invoice.view', $invoice->id) }}">{{ $invoice->reference_number }}</a></td>
                        <td>{{ $invoice->supplier?->name }}</td>
                        <td>{{ $invoice?->invoice_date }}</td>
                        <td>

                            @if ($invoice->status == 'UNPAID')
                                <span class="badge bg-inverse-danger">unpaid</span>
                            @elseif($invoice->status == 'PARTIALY-PAID')
                                <span class="badge bg-inverse-warning">partial</span>
                            @elseif($invoice->status == 'PAID')
                                <span class="badge bg-inverse-success">paid</span>
                            @endif
                        </td>

                        <td>{{ numberFormat($invoice->total) }}</td>
                        <td>{{ numberFormat($invoice->withheldAmount()) }}</td>
                        <td>{{ numberFormat($invoice->paid()) }}</td>
                        <td>{{ numberFormat($invoice->total - $invoice->paid() - $invoice->withheldAmount()) }} </td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('invoices.view')
                                        <a class="dropdown-item" href="{{ route('invoice.view', $invoice->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            No invoices were found
                        </td>
                    </tr>
                @endforelse
                <!-- Total Row -->
                <tr>
                    <td colspan="5" class="text-end fs-6"><strong>Total:</strong></td>
                    <td><strong>{{ numberFormat($total) }}</strong></td>
                    <td><strong>{{ numberFormat($total_withheld_amount) }}</strong></td>
                    <td><strong>{{ numberFormat($paid) }}</strong></td>
                    <td><strong>{{ numberFormat($outstanding) }}</strong></td>
                    <td></td>
                </tr>
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $invoices->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteInvoice" title="Are you sure you want to delete the invoice?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
