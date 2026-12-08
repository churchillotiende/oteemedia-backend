<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Approvers">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Approvers" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('leave.approver') }}" title="Add Approver" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
        </div>
        <div class="row" style="margin-top: 10px;">
            <div class="col-md-12">
                <x-data.table>
                    <x-slot:thead>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Request</th>
                        <th>Approver Name</th>
                        <th class="text-nowrap">Approver Level</th>
                        <th class="text-nowrap">Final Approver</th>
                        <!-- <th>Role</th> -->
                        <th class="text-right no-sort">Action</th>
                    </x-slot>
                    <x-slot:tbody>

                        @forelse ($users as $items)
                            <tr>
                                <td>{{ $items->emp_id }}</td>
                                <td>
                                    {{ $items->employee_name }}
                                </td>
                                <td>{{ $items->request }}</td>
                                <td>{{ $items->approver_name }}</td>
                                {{-- <td>{{ $items->company }}</td> --}}
                                <td>{{ $items->approval_level }}</td>
                                <td>{{ $items->final_approver }}</td>
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                class="material-icons">more_vert</i></a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="{{ route('edit.leave.approver', $items->id) }}">
                                                <i class="fa fa-pencil m-r-5"></i> Edit
                                            </a>

                                            <a class="dropdown-item" wire:click="delete({{ $items->id }})" onclick="return confirm('Are you sure to want to delete it?')"><i
                                                    class="fa fa-trash-o m-r-5"></i> Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    No approvers were found
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </div>
        </div>
        <x-nav.pagination>
            {{ $users->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>
