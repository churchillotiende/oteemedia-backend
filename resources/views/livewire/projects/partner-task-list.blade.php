<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.partner-side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Task List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Project List" href="{{ route('partner.projects-list') }}" />
            <x-nav.crumbs.active title="Task List" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('partner.create-task', $project_id) }}" title="Create Task" />
            <x-action.back-link href="{{ route('partner.projects-list') }}" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                @foreach (array_keys($tasksByStatus) as $status)
                    <th>{{ $status }}</th>
                @endforeach
            </x-slot>
            <x-slot:tbody>
                @foreach ($tasksByStatus as $tasks)
                    <td>
                        @foreach ($tasks as $task)
                            {{-- <a href="{{ route('project.task-edit', $task['id']) }}"> --}}
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-3">
                                        <div>
                                            <span class="d-block">{{ $task['name'] }}</span>
                                        </div>
                                        <div>
                                            <button class="dropdown-item" wire:click="confirmDelete({{ $task['id'] }})" data-bs-toggle="modal" data-bs-target="#deleteTask"><i
                                                    class="fa-regular fa-trash-can m-r-5"></i></button>
                                        </div>

                                    </div>
                                    <h3 class="mb-3">{{ $task['description'] }}</h3>

                                    <div class="d-flex justify-content-between mb-3">
                                        <div>
                                            <p class="mb-0">{{ $task['start_date'] }}</p>
                                        </div>
                                        <div>
                                            <a class="dropdown-item" href="{{ route('project.task-edit', ['projectId' => $project_id, 'taskId' => $task['id']]) }}"><i
                                                    class="fa-solid fa-pencil m-r-5"></i></a>
                                        </div>

                                    </div>

                                </div>
                            </div>
                            {{-- </a> --}}
                        @endforeach
                    </td>
                @endforeach
            </x-slot:tbody>

        </x-data.table>
    </x-card.base>

    <x-layouts.modal id="deleteTask" title="Are you sure you want to delete the Task?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>
