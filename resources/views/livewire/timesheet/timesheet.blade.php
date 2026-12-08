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

    <x-layouts.page-header title="Timesheet">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Timesheet" />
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
                <th>Name</th>
                <th>Description</th>
                <th>End Date</th>

            </x-slot>
            <x-slot:tbody>
                @if (isset($projects))
                    @foreach ($projects as $item)
                        <tr onclick="window.location='{{ route('project.timesheet.tasks', $item->id) }}'" style="cursor: pointer;">
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->end_date }}</td>
                        </tr>
                    @endforeach
                @endif

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    {{-- @if (isset($projects))
              <x-nav.pagination>
                {{ $projects->links() }}
              </x-nav.pagination>
              @endif --}}

</x-layouts.page>
