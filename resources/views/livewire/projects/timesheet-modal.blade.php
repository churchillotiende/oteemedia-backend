<li class="nav-item">
    <a class="dropdown-toggle nav-link" data-bs-toggle="modal" data-bs-target="#timeEntriesModal" x-data="{ elapsedTime: {{ $active_task->elapsed_time }}, timerOn: {{ $active_task->timer_on }} }" x-init="setInterval(() => {
        if (timerOn) elapsedTime++;
    }, 60000)" wire:key="{{ now() }}">
        <i class="fa-solid fa-clock"></i>

        <span class="elapsed-time" x-show="timerOn" style="display: inline-block; margin-left: 5px;">
            <span x-text="Math.floor(elapsedTime / 60)"></span>h
            <span x-text="`${Math.floor(elapsedTime % 60)}`.padStart(2, '0')"></span>m
        </span>

    </a>

    <x-layouts.modal id="timeEntriesModal" title="Your Tasks" data-bs-backdrop="false">
        <section class="d-flex flex-column gap-2" wire:key="{{ now() }}">
            @foreach ($tasks as $task)
                <div class="d-flex justify-content-between align-items-center" x-data="{ elapsedTime: {{ $task->elapsed_time }}, timerOn: {{ $task->timer_on }}, timerStatus: '{{ $task->timer_status }}' }" x-init="setInterval(() => {
                    if (timerOn) elapsedTime++;
                }, 60000)" wire:key="{{ $task->id }}">
                    <div class="d-flex flex-column">
                        <div class="fs-5">#{{ $task->id }} - {{ $task->name }}</div>
                        <div class="fw-light">{{ $task->project_name }}</div>
                    </div>

                    <div class="d-flex flex-column align-items-end" x-data>
                        <div class="d-flex gap-1 align-items-end" x-data>
                            <template x-if="timerStatus !== 'active'">
                                <span>
                                    <x-action.button size="sm" icon="fa-solid fa-play" wire:click="startTask({{ $task->id }})" />
                                </span>
                            </template>
                            <template x-if="timerStatus == 'active'">
                                <span>
                                    <x-action.button size="sm" icon="fa-solid fa-pause" color="warning" wire:click="pauseTask({{ $task->id }})" />
                                </span>
                            </template>
                            <template x-if="timerStatus == 'active' || timerStatus == 'paused'">
                                <span>
                                    <x-action.button size="sm" icon="fa-solid fa-stop" color="danger" wire:click="stopTask({{ $task->id }})" />
                                </span>
                            </template>

                        </div>

                        <span class="elapsed-time" x-show="timerOn" style="display: inline-block; margin-left: 5px;">
                            <span x-text="Math.floor(elapsedTime / 60)"></span>h
                            <span x-text="`${Math.floor((elapsedTime % 60))}`.padStart(2, '0')"></span>m
                        </span>
                    </div>
                </div>
            @endforeach
        </section>

        <x-slot:footer>
            <div class="col-12 d-flex align-items-center justify-content-end gap-2">
                <span>
                    <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                </span>
                <a href="{{ route('project.timesheet.tasks') }}" class="dropdown-toggle nav-link">
                    <x-action.button text="Timesheet" icon="fa-regular fa-trash-can m-r-5" />
                </a>
            </div>
        </x-slot>
    </x-layouts.modal>
</li>
