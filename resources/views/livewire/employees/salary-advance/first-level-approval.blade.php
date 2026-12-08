<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Salary Advance First Level Approval">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Salary Advance First Level Approvals" />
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
                                <th>Amount </th>
                                <th>Comments</th>
                                <th>Approver Comment</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($advances as $key => $data)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td onclick="window.location='{{ route('salary-advance.approval.first-view', $data->id) }}'" style="cursor: pointer">{{ $data->name }}</td>
                                    <td>{{ $data->amount }}</td>
                                    <td>{{ $data->applicants_comment }}</td>
                                    <td>{{ $data->approver_comment }}</td>
                                    <td>{{ $data->date }}</td>
                                    <td>{{ $data->status }}</td>
                                    @if ($data->status !== 'Declined')
                                        <x-data.td-action-dropdown>
                                            @can('advance_first_level_approvals.update')
                                                <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('salary-advance.approval.first-view', $data->id) }}" />
                                            @endcan
                                        </x-data.td-action-dropdown>
                                    @endif
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                    <x-nav.pagination>{{ $advances->links() }}</x-nav.pagination>
                </div>
            </div>
        </div>
    </div>
</x-layouts.page>
