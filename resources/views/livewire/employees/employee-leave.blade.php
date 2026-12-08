<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employees">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leaves" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('employee.leave.store') }}" title="Add Leave" />
        </x-slot>
    </x-layouts.page-header>
    <div class="content container-fluid">
        <div class="row">
            <div class="col-md-3">
                <div class="stats-info">
                    <h6>Today Presents</h6>
                    <h4>12 / 60</h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-info">
                    <h6>Planned Leaves</h6>
                    <h4>8 <span>Today</span></h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-info">
                    <h6>Unplanned Leaves</h6>
                    <h4>0 <span>Today</span></h4>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-info">
                    <h6>Pending Requests</h6>
                    <h4>12</h4>
                </div>
            </div>
        </div>
        <x-card.base>

            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-striped custom-table mb-0 datatable">
                            <thead>
                                <tr>
                                    <th>Leave Type</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Leave Reason</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @if (!empty($leaves))
                                    @foreach ($leaves as $items)
                                        <tr>
                                            <td class="leave_type">{{ $items->leave_type }}</td>
                                            <td class="from_date">{{ $items->validate_from }}</td>
                                            <td>{{ date('d F, Y', strtotime($items->validate_to)) }}</td>
                                            <td class="leave_reason">{{ $items->leave_reason }}</td>
                                            <td class="text-center">
                                                <div class="dropdown action-label">
                                                    <a class="btn btn-white btn-sm btn-rounded dropdown-bs-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-dot-circle-o text-purple"></i>
                                                        {{ $items->status }}
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a class="dropdown-item" href="#"><i class="fa fa-dot-circle-o text-purple"></i> New</a>
                                                        <a class="dropdown-item" href="#"><i class="fa fa-dot-circle-o text-info"></i> Pending</a>
                                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#approve_leave"><i
                                                                class="fa fa-dot-circle-o text-success"></i>
                                                            Approved</a>
                                                        <a class="dropdown-item" href="#"><i class="fa fa-dot-circle-o text-danger"></i> Declined</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right">
                                                <div class="dropdown dropdown-action">
                                                    <a href="#" class="action-icon dropdown-bs-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="material-icons">more_vert</i></a>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a href="{{ url('/leaves/employee/edit/' . $items->id) }}" class="dropdown-item leaveUpdate" data-toggle="modal"><i
                                                                class="fa fa-pencil m-r-5" href="{{ url('/leaves/edit' . $items->id) }}"></i>
                                                            Edit</a>
                                                        <a class="dropdown-item leaveDelete" href="#" wire:click.prevent="delete({{ $items->id }})" data-toggle="modal"
                                                            data-target="#delete_approve"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </x-card.base>
    </div>
    </x-layouts.page-header>
