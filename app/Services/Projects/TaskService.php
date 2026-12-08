<?php

namespace App\Services\Projects;

use App\DTOs\ActiveTaskDTO;
use App\Enum\TimerStatus;
use App\Models\ProjectTimeEntry;
use App\Models\Task;
use App\Models\TimeEntry;
use Illuminate\Database\Eloquent\Builder;

class TaskService
{
    public static function getActiveTimeEntry(): ?TimeEntry
    {
        return once(function () {
            /** @var TimeEntry|null $time_entry */
            $time_entry = TimeEntry::query()
                ->where('user_id', auth()->id())
                ->with('projectTimeEntry.task')
                ->whereHas('projectTimeEntry.task', function (Builder $q) {
                    $q->where('timer_status', TimerStatus::ACTIVE);
                })
                ->orderByDesc('start_time')
                ->first();

            return $time_entry;
        });
    }

    public static function getActiveTask(): ?ActiveTaskDTO
    {
        return once(function () {
            $time_entry = self::getActiveTimeEntry();

            $elapsed_time = 0;
            if ($time_entry) {
                $task = $time_entry->projectTimeEntry->task;
                $task->loadSum('time_entries', 'duration');
                $elapsed_time = floatval($task->time_entries_sum_duration ?? 0) + $time_entry->start_time->diffInMinutes(now());
            }

            $active_task = new ActiveTaskDTO(start_time: $time_entry?->start_time, elapsed_time: $elapsed_time, timer_on: $time_entry ? 'true' : 'false', timer_status: $time_entry ? TimerStatus::ACTIVE : TimerStatus::PENDING, time_entry_id: $time_entry?->id);

            return $active_task;
        });
    }

    public static function startTask(int $task_id): TimeEntry
    {
        return \DB::transaction(function () use ($task_id) {
            // Pause all other all other time entries
            TimeEntry::query()->where('user_id', auth()->id())->whereNull('end_time')->get()->each->pause();

            $task = Task::query()->findOrFail($task_id);
            $task->timer_status = TimerStatus::ACTIVE;
            $task->save();

            $time_entry = TimeEntry::query()->create([
                'user_id' => auth()->id(),
                'start_time' => now(),
                'end_time' => null,
                'duration' => null,
            ]);

            ProjectTimeEntry::query()->create([
                'project_id' => $task->project_id,
                'task_id' => $task->id,
                'time_entry_id' => $time_entry->id,
            ]);

            return $time_entry;
        });
    }

    public static function pauseTask(int $task_id): void
    {
        \DB::transaction(function () use ($task_id) {
            // Pause all time_entries related to this task
            $task = Task::query()->findOrFail($task_id);

            $task->time_entries()->whereNull('end_time')->get()->each->pause();
        });
    }

    public static function stopTask(int $task_id): void
    {
        \DB::transaction(function () use ($task_id) {
            // Stop all time_entries related to this task
            $task = Task::query()->findOrFail($task_id);

            $task->time_entries()->whereNull('end_time')->get()->each->stop();

            // INFO: Just in case this task does not have active time entries, explicitly mark it as stopped
            // This can on occur when a task is paused, and the user want to stop it completely
            $task->timer_status = TimerStatus::STOPPED;
            $task->save();
        });
    }

    public static function pauseTimeEntry(TimeEntry $timeEntry): void
    {
        $timeEntry->end_time = now();
        $timeEntry->duration = $timeEntry->start_time->diffInMinutes(now());
        $timeEntry->save();

        // Check if projectTimeEntry and task are present
        if ($timeEntry->projectTimeEntry && $timeEntry->projectTimeEntry->task) {
            $task = $timeEntry->projectTimeEntry->task;
            $task->timer_status = TimerStatus::PAUSED;
            $task->save();
        } else {
            \Log::error('ProjectTimeEntry or Task is null for TimeEntry ID: '.$timeEntry->id);
        }
    }

    public static function stopTimeEntry(TimeEntry $timeEntry): void
    {
        $timeEntry->end_time = now();
        $timeEntry->duration = $timeEntry->start_time->diffInMinutes(now());
        $timeEntry->save();

        // Check if projectTimeEntry and task are present
        if ($timeEntry->projectTimeEntry && $timeEntry->projectTimeEntry->task) {
            $task = $timeEntry->projectTimeEntry->task;
            $task->timer_status = TimerStatus::STOPPED;
            $task->save();
        } else {
            \Log::error('ProjectTimeEntry or Task is null for TimeEntry ID: '.$timeEntry->id);
        }
    }
}
