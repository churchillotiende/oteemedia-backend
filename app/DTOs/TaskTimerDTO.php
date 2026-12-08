<?php

namespace App\DTOs;

use App\Enum\TimerStatus;
use App\Models\Task;
use Carbon\Carbon;

class TaskTimerDTO
{
    public int $id;

    public string $name;

    public string $project_name;

    public ?Carbon $start_time;

    public float $elapsed_time;

    public string $timer_on;

    public string $timer_status;

    public function __construct(Task $task)
    {

        $latest_time_entry = $task->time_entries->last();
        $start_time = $latest_time_entry?->start_time ?? null;
        $this->elapsed_time = floatval($task->time_entries_sum_duration ?? 0) + ($start_time?->diffInMinutes(now()) ?? 0);

        $this->id = $task->id;
        $this->name = $task->name;
        $this->project_name = $task->project?->name ?? 'No Project';
        $this->start_time = $start_time;
        $this->elapsed_time = $this->elapsed_time;
        $this->timer_on = $task->timer_status->value == TimerStatus::ACTIVE->value ? 'true' : 'false';
        $this->timer_status = $task->timer_status?->value ?? TimerStatus::PENDING->value;
    }
}
