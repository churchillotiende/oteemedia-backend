<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Post Invoice">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Invoices" />
        </x-slot>
        <x-slot:actions>
            @can('invoices.create')
                <x-action.create-link href="{{ route('invoice.edit') }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div class="row">
            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by invoice id" />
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
                <x-form.input label="Start Date" wire:model.live.debounce.750ms="startDate" name="startDate" type="date" />
            </div>

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="End Date" wire:model.livedebounce.750ms="endDate" name="endDate" type="date" />
            </div>
        </div>
        <div class="py-2"></div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Invoice No</th>
                <th>supplier</th>
                <th>Date</th>                
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $invoice->reference_number }}</td>
                        <td>{{ $invoice->supplier?->name }}</td>
                        <td>{{ $invoice->invoice_date }}</td>                        
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    @can('invoices.update')
                                        <a class="dropdown-item" href="{{ route('invoice.edit', $invoice->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('invoices.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $invoice->id }})" data-bs-toggle="modal" data-bs-target="#deleteInvoice"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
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
