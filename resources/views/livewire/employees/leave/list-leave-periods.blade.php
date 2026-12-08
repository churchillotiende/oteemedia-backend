<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Periods">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Periods" />
        </x-slot>
        @can('leave_periods.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('leave.period.edit') }}" title="New" />
            </x-slot>
        @endcan
    </x-layouts.page-header>

    <!-- Page Content -->
    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <x-data.table>
                        <x-slot:thead>
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th>Leave Period</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </x-slot>
                        <x-slot:tbody>
                            @foreach ($leave_periods as $key => $data)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $data->leave_period_name }}</td>
                                    <td>{{ $data->leave_period_start_date }}</td>
                                    <td>{{ $data->leave_period_end_date }}</td>
                                    <td>{{ $data->leave_period_status }}</td>
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                @can('leave_periods.update')
                                                    <a class="dropdown-item" href="{{ url('/leaves/leave-period/' . $data->id) }}" data-toggle="modal"
                                                        data-target="#edit_designation"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                @endcan
                                                @can('leave_periods.delete')
                                                    <button class="dropdown-item" wire:click="confirmDelete({{ $data->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#deleteLeavePeriod"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                                @endcan
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </x-slot:tbody>

                    </x-data.table>
                    <x-nav.pagination>
                        {{ $leave_periods->links() }}
                    </x-nav.pagination>
                </div>
            </div>
        </div>
    </x-card.base>
    <x-layouts.modal id="deleteLeavePeriod" title="Are you sure you want to delete the leave period?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
