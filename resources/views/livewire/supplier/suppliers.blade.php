<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Suppliers">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Suppliers" />
        </x-slot>
        <x-slot:actions>
            @can('suppliers.create')
                <x-action.create-link href="{{ route('supplier.edit') }}" />
            @endcan
            @can('suppliers.export')
                <x-action.export-link href="{{ route('suppliers.export-pdf') }}" title="PDF" />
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
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Opening Balance</th>
                <th>Country</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td onclick="window.location='{{ route('supplier.view', $supplier->id) }}'" style="cursor:pointer">{{ $supplier->name }}</td>
                        <td>{{ $supplier->email }}</td>
                        <td>{{ $supplier->phone_number }}</td>
                        <td>{{ $supplier->opening_balance }}</td>
                        <td>{{ $supplier->country?->name }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('suppliers.update')
                                        <a class="dropdown-item" href="{{ route('supplier.edit', $supplier->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('suppliers.view')
                                        <a class="dropdown-item" href="{{ route('supplier.view', $supplier->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('suppliers.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $supplier->id }})" data-bs-toggle="modal" data-bs-target="#deleteSupplier"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No Suppliers were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $suppliers->links() }}
        </x-nav.pagination>
    </x-card.base>

    <x-layouts.modal id="deleteSupplier" title="Are you sure you want to delete the supplier?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
