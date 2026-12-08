<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Entitlements">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Entitlements" />
        </x-slot>
        @can('entitlements.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('leave.entitlement') }}" title="New" />
            </x-slot>
        @endcan
    </x-layouts.page-header>

    <!-- Page Content -->
    <x-card.base>
        <div class="row g-1">

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
            </div>

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="leave_type" placeholder="Search by leave type" />
            </div>
        </div>
        <br>
        <x-data.table class="table table-striped custom-table mb-0 datatable">
            <x-slot:thead>
                <th>Employee ID</th>
                <th>Name </th>
                <th>Carry Over Expiry Date</th>
                <th>Days Allocated</th>
                <th>Leave Type</th>
                <th class="text-right">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($entitlements as $key => $data)
                    <tr>
                        <td>{{ $data->emp_id }}</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->carry_over_expiry_date }}</td>
                        <td>{{ $data->days_allocated }}</td>
                        <td>{{ $data->leave_type }}</td>
                        <td class="text-right">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('entitlements.update')
                                        <a class="dropdown-item" href="{{ route('leave.entitlement.edit', $data->id) }}" data-toggle="modal" data-target="#edit_designation"><i
                                                class="fa fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('entitlements.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $data->id }})" data-bs-toggle="modal" data-bs-target="#deleteEntitlement"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $entitlements->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteEntitlement" title="Are you sure you want to delete the Entitlement?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
