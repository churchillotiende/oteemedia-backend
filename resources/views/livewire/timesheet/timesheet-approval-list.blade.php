<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Timesheet Approval">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Timesheet Approval" />
        </x-slot>

    </x-layouts.page-header>

    {{-- <div>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Timer</h5>
                <div class="btn-group" role="group">
                    <button wire:click="startTimer" class="btn btn-primary">Start</button>
                    <button wire:click="stopTimer" class="btn btn-success">Stop</button>
                </div>
            </div>
        </div>
    </div> --}}

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Project Name</th>
                <th>Task Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Action</th>
            </x-slot>
            <x-slot:tbody>

                @foreach ($tasks as $item)
                    <tr>
                        <td>{{ $item->project->name }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->start_date }}</td>
                        <td>{{ $item->end_date }}</td>
                        <td>pending</td>
                        <td>
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <button class="dropdown-item" wire:click="approve({{ $item->id }})">Approve</button>
                                    <button class="dropdown-item" wire:click="decline({{ $item->id }})">Decline</button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>

    <x-nav.pagination>
        {{ $tasks->links() }}
    </x-nav.pagination>

</x-layouts.page>
