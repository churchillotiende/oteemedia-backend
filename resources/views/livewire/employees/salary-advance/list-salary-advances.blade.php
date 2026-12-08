<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Salary Advance Requests">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Salary AdvanceLeave Requests" />
        </x-slot>
        @can('salary_advances.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('salary-advance.view') }}" title="New" />
            </x-slot>
        @endcan

    </x-layouts.page-header>

    <!-- Page Content -->
    <x-card.base>
        <x-data.table>
            <x-slot:thead>

                <th>Employee ID </th>
                <th>Name </th>
                <th>Amount</th>
                <th>Applicant Comment</th>
                <th>Approver Comment</th>
                <th>Status</th>
                <th class="text-right">Action</th>

            </x-slot>
            <x-slot:tbody>
                @foreach ($advances as $data)
                    <tr onclick="window.location='{{ route('salary-advance.view', $data->id) }}'" style="cursor: pointer">
                        <td>{{ $data?->emp_id }}</td>
                        <td>{{ $data?->name }}</td>
                        <td>{{ $data?->amount }}</td>
                        <td>{{ $data?->applicants_comment }}</td>
                        <td>{{ $data?->final_approver_comment }}</td>
                        <td>{{ $data?->status }}</td>
                        <td class="text-right">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('salary-advance.view', $data->id) }}">Edit</a>
                                    @can('salary_advances.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $data->id }})" data-bs-toggle="modal" data-bs-target="#deleteSalaryAdvance"><i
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
            {{ $advances->links() }}
        </x-nav.pagination>
    </x-card.base>
    <x-layouts.modal id="deleteSalaryAdvance" title="Are you sure you want to delete the salary advance?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
