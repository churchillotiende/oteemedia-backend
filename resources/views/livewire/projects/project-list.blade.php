<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Project List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Project List" />
        </x-slot>
        <x-slot:actions>
            @can('projects.create')
                <x-action.create-link href="{{ route('project.create') }}" title="Create Project" />
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Donor</th>
                <th>Partner</th>
                <th>Employee</th>
                <th>Thematic Area</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($projects as $item)
                    <tr>
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;margin-top:-20px;cursor:pointer"
                            onclick="window.location='{{ route('project.view', $item->id) }}'">{{ $item->name }}
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->donors as $donor)
                                    <li>{{ $donor->name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->partners as $partner)
                                    <li>{{ $partner->name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->employees as $employee)
                                    <li>{{ $employee->name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul>
                                @foreach ($item->thematicAreas as $thematicArea)
                                    <li>{{ $thematicArea->title }}</li>
                                @endforeach
                            </ul>
                        </td>

                        <td>{{ $item->start_date }}</td>
                        <td>{{ $item->end_date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('projects.view')
                                        <a class="dropdown-item" href="{{ route('project.view', $item->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('projects.update')
                                        <a class="dropdown-item" href="{{ route('project.edit', $item->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('tasks.update')
                                        <a class="dropdown-item" href="{{ route('project.tasks.list', $item->id) }}"><i class="fa-solid fa-eye m-r-5"></i> Tasks</a>
                                    @endcan
                                    @can('milestones')
                                        <a class="dropdown-item" href="{{ route('project.milestones', $item->id) }}"><i class="fa-solid fa-eye m-r-5"></i> Milestones</a>
                                    @endcan
                                    @if (!$loggedInemployee)
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteProject"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endif

                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $projects->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteProject" title="Are you sure you want to delete the Project?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
