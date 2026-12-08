<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Milestone List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Project List" href="{{ route('partner.projects-list') }}" />
            <x-nav.crumbs.active title="Milestone List" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('partner.milestone-create', $project_id) }}" title="Create Milestone" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Description</th>
                <th>Project</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($milestones as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>
                            {{ $item->description }}
                        </td>
                        <td>
                            {{ $item->project->name }}
                        </td>
                        <td>{{ $item->start_date }}</td>
                        <td>{{ $item->end_date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('project.milestones-edit', [$project_id, $item->id]) }}"><i class="fa-solid fa-pencil m-r-5"></i>
                                        Edit</a>
                                    <button class="dropdown-item" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteMilestone"><i
                                            class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    {{-- <x-nav.pagination>
        {{ $milestones->links() }}
    </x-nav.pagination> --}}

    <x-layouts.modal id="deleteMilestone" title="Are you sure you want to delete the Milestone?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
