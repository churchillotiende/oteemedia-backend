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
                                <th>Name </th>
                                <th>Leave Type </th>
                                <th>Delegated To</th>
                                <th>Applicant Comment</th>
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
                                    <td>{{ ++$key }}</td>
                                    <td onclick="window.location='{{ route('leave.final-approval.view', $data->id) }}'" style="cursor: pointer">{{ $data->employee }}</td>
                                    <td>{{ $data->leave_type }}</td>
                                    <td>{{ $data->delegated_to }}</td>
                                    <td>{{ $data->comments }}</td>
                                    <td>{{ $data->approver_comment }}</td>
                                    <td>{{ $data->start_date }}</td>
                                    <td>{{ $data->end_date }}</td>
                                    <td>{{ $data->no_of_days }}</td>
                                    <td>{{ $data->status }}</td>
                                    <x-data.td-action-dropdown>
                                        @can('final_level_approvals.view')
                                            <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('leave.final-approval.view', $data->id) }}" />
                                        @endcan
                                    </x-data.td-action-dropdown>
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
</x-layouts.page>
