<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Requests">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Requests" />
        </x-slot>

    </x-layouts.page-header>

    <!-- Page Content -->
    <div class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table mb-0 datatable">
                        <thead>
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th>Name</th>
                                <th>Leave Type </th>
                                <th>Delegated To</th>
                                <th>Comments</th>
                                <th>Approver Comment</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Number of Days</th>
                                <th>Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($leaves as $key => $data)
                                <tr>
                                    @can('first_level_approvals.view')
                                        <td>{{ ++$key }}</td>
                                    @endcan
                                    <td onclick="window.location='{{ route('leave.first-approval.view', $data->id) }}'" style="cursor:pointer">{{ $data->employee }}</td>
                                    <td>{{ $data->leave_type }}</td>
                                    <td>{{ $data->delegated_to }}</td>
                                    <td>{{ $data->comments }}</td>
                                    <td>{{ $data->approver_comment }}</td>
                                    <td>{{ $data->start_date }}</td>
                                    <td>{{ $data->end_date }}</td>
                                    <td>{{ $data->no_of_days }}</td>
                                    <td>{{ $data->status }}</td>
                                    @if ($data->status !== 'Declined' && $data->status !== 'Approved')
                                        <x-data.td-action-dropdown>
                                            @can('first_level_approvals.view')
                                                <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('leave.first-approval.view', $data->id) }}" />
                                            @endcan
                                            @can('leaves.delete')
                                                <button class="dropdown-item" wire:click="confirmDelete({{ $data->id }})" data-bs-toggle="modal"
                                                    data-bs-target="#deleteLeaveRequest"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                            @endcan
                                        </x-data.td-action-dropdown>
                                    @endif
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                    <x-nav.pagination>
                        {{ $leaves->links() }}
                    </x-nav.pagination>
                </div>
            </div>
        </div>
    </div>
    <x-layouts.modal id="deleteLeaveRequest" title="Are you sure you want to delete the leave request?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
