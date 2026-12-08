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
            <x-nav.crumbs.link title="Timesheet Projects" href="{{ route('project.timesheet') }}" />
            <x-nav.crumbs.active title="Timesheet Tasks" />
        </x-slot>
        <x-slot:actions>
            @can('projects.view')
                <x-action.create-link href="{{ route('project.list') }}" title="Create Task" />
            @endcan
            <x-action.back-link href="{{ route('project.timesheet') }}" />
        </x-slot>
    </x-layouts.page-header>

    <div class="mb-2">
        <x-card.base>
            <div class="row">
                <div class="col-md-4">
                    <label for="week-picker">Select Week:</label>
                    <div class="card p-2">
                        <div class="d-flex align-items-center">
                            <button wire:click="showPreviousWeek" class="btn-sm btn-secondary mr-2" style="margin-right:10px;border:1px solid #d3d3d3;">
                                <i class="fas fa-arrow-left"></i>
                            </button>
                            <input type="date" id="week-picker" wire:model.live="selectedWeek" class="form-control" />
                            <button wire:click="showNextWeek" class="btn-sm btn-secondary ml-2" style="margin-right:5px;border:1px solid #d3d3d3;">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>
                </div>
                <div class="col-md-3">
                    <x-form.select wire:model.live.debounce.750ms="project_id" placeholder="Type to search">
                        <option value="" selected>-- Select Project --</option>
                        @if ($projects)
                            @foreach ($projects as $project)
                                <option value="{{ $project?->id }}">{{ $project?->name }}</option>
                            @endforeach
                        @else
                            <option value="" disabled>No projects available</option>
                        @endif

                    </x-form.select>
                </div>
                <div class="col-md-3">
                    <x-form.select wire:model.live.debounce.750ms="task_id">
                        <option value="" selected>--Select Task--</option>
                        @if ($tasks)
                            @foreach ($tasks as $task)
                                <option value="{{ $task?->id }}">{{ $task?->name }}</option>
                            @endforeach
                        @else
                            <option value="" disabled>No tasks available</option>
                        @endif
                    </x-form.select>
                </div>
            </div>
        </x-card.base>
    </div>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th class="task_tr">#</th>
                <th>Name</th>
                @foreach ($dates as $date)
                    <th class="py-2 px-4">{{ $date->format('D, M d') }}</th>
                @endforeach
                <th>Time Spent</th>
            </x-slot:thead>
            <x-slot:tbody>
                @if ($tasks)
                    @foreach ($tasks as $item)
                        <tr wire:key="{{ $item->id }}">
                            <td x-data="{ timerOn: {{ $item->timer_on }}, timerStatus: '{{ $item->timer_status }}' }" x-init="setInterval(() => {
                                if (timerOn) elapsedTime++;
                            }, 60000)">
                                <template x-if="timerStatus !== 'active'">
                                    <span>
                                        <x-action.button size="sm" icon="fa-solid fa-play" wire:click="startTask({{ $item->id }})" />
                                    </span>
                                </template>
                                <template x-if="timerStatus == 'active'">
                                    <span>
                                        <x-action.button size="sm" icon="fa-solid fa-pause" color="warning" wire:click="pauseTask({{ $item->id }})" />
                                    </span>
                                </template>
                                <template x-if="timerStatus == 'active' || timerStatus == 'paused'">
                                    <span>
                                        <x-action.button size="sm" icon="fa-solid fa-stop" color="danger" wire:click="stopTask({{ $item->id }})" />
                                    </span>
                                </template>
                            </td>

                            <td class="wrap_project_name">{{ $item->project_name }} {{ $item->name }}</td>

                            @foreach ($dates as $date)
                                <td class="py-2 px-4">
                                    {{ $this->calculateTaskTime($item, $date) }}
                                </td>
                            @endforeach

                            <td class="py-2 px-4">
                                {{ $this->calculateTotalTime($item) }}
                            </td>
                        </tr>
                    @endforeach
                @endif
            </x-slot:tbody>
        </x-data.table>
        <x-nav.pagination>
            {{ $tasks?->links() }}
        </x-nav.pagination>
    </x-card.base>

</x-layouts.page>
