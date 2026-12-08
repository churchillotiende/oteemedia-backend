<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Approval Workflows">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Approval Workflows" />
        </x-slot>
        <x-slot:actions>
            @can('approval_workflows.create')
                <x-action.create-link href="{{ route('approval-workflow.edit') }}" />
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
                <th>Type</th>
                <th>Stages</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($approvalWorkflows as $approvalWorkflow)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($approvalWorkflow->type == 'purchase_order')
                                Purchase Order
                            @elseif($approvalWorkflow->type == 'requisition')
                                Requisition
                            @elseif($approvalWorkflow->type == 'budget')
                                Budget
                            @endif
                        </td>
                        <td>{{ $approvalWorkflow->stages }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('approval_workflows.update')
                                        <a class="dropdown-item" href="{{ route('approval-workflow.edit', $approvalWorkflow->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('approval_workflows.view')
                                        <a class="dropdown-item" href="{{ route('approval-workflow.view', $approvalWorkflow->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('approval_workflows.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $approvalWorkflow->id }})" data-bs-toggle="modal"
                                            data-bs-target="#deleteApprovalWorkflow"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            No approval workflows were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $approvalWorkflows->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteApprovalWorkflow" title="Are you sure you want to delete this work flow?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
