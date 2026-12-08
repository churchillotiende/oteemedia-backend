<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Types">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Types" />
        </x-slot>
        @can('leave_types.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('leave.type.edit') }}" title="New" />
            </x-slot>
        @endcan
    </x-layouts.page-header>

    <!-- Page Content -->
    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table mb-0 datatable">
                        <thead>
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th>Leave Type </th>
                                <th>Maximum Consecutive Days Taken</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($leaves as $key => $data)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $data->name_of_leave_type }}</td>
                                    <td>{{ $data->maximum_consecutive_days_taken }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                @can('leave_types.update')
                                                    <a class="dropdown-item" href="{{ url('/leaves/leave-type/' . $data->id) }}" data-toggle="modal" data-target="#edit_designation"><i
                                                            class="fa fa-pencil m-r-5"></i> Edit</a>
                                                @endcan
                                                @can('leave_types.delete')
                                                    <button class="dropdown-item" wire:click="confirmDelete({{ $data->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#deleteLeaveType"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                                @endcan
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-card.base>
    <x-layouts.modal id="deleteLeaveType" title="Are you sure you want to delete the leave type?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
