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

    <x-layouts.page-header title="Schedules">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Schedules" />
        </x-slot>
        <x-slot:actions>
            @can('schedules.create')
                <x-action.create-link href="{{ route('schedule.edit') }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>ID</th>
                <th>Schedule</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Location</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Notes</th>
                <th>Status</th>
                <th>Actions</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->id }}</td>
                        <td>{{ $record->title }}</td>
                        {{-- <td>{{ $record->start_date?->toDateTimeString() }}</td> --}}
                        <td>
                            @if ($record->start_date instanceof \Carbon\Carbon || $record->start_date instanceof \DateTime)
                                {{ $record->start_date->toDateTimeString() }}
                            @elseif ($record->start_date)
                                {{ \Carbon\Carbon::parse($record->start_date)->toDateTimeString() }}
                            @else
                                {{-- Handle the case where $record->start_date is null or not set --}}
                            @endif
                        </td>
                        <td>
                            @if ($record->end_date instanceof \Carbon\Carbon || $record->end_date instanceof \DateTime)
                                {{ $record->end_date->toDateTimeString() }}
                            @elseif ($record->end_date)
                                {{ \Carbon\Carbon::parse($record->end_date)->toDateTimeString() }}
                            @else
                                {{-- Handle the case where $record->start_date is null or not set --}}
                            @endif
                        </td>
                        <td>{{ $record->location }}</td>
                        <td>{{ $record->start_time }}</td>
                        <td>{{ $record->end_time }}</td>
                        <td>{{ $record->notes }}</td>
                        <td>{{ $record->status }}</td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('schedule.show', $record->id) }}" />
                            @can('schedules.update')
                                <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('schedule.edit', $record->id) }}" />
                            @endcan
                            @can('schedules.update')
                                <button class="dropdown-item" wire:click="confirmCompletion({{ $record->id }})" data-bs-toggle="modal" data-bs-target="#markAsDone"><i
                                        class="fa fa-check m-r-5"></i></i> Mark as done</button>
                            @endcan
                            @can('schedules.update')
                                <button class="dropdown-item" wire:click="confirmCancelling({{ $record->id }})" data-bs-toggle="modal" data-bs-target="#cancel"><i
                                        class="fa fa-check m-r-5"></i></i>
                                    Cancel</button>
                            @endcan
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $records->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="markAsDone" title="Are you sure you want to confirm  this?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Confirm" icon="fa fa-check m-r-5" wire:click="markAsDone" />
        </div>

    </x-layouts.modal>
    <x-layouts.modal id="cancel" title="Are you sure you want to confirm  this?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Confirm" icon="fa fa-check m-r-5" wire:click="Cancel" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
