<?php

namespace App\Livewire\Projects;

use App\DTOs\TaskTimerDTO;
use App\Models\Task;
use App\Services\Projects\TaskService;
use Auth;
use Livewire\Component;

class TimesheetModal extends Component
{
    public function render()
    {
        $active_task = TaskService::getActiveTask();

        $tasks = $this->getTasks();

        return view('livewire.projects.timesheet-modal', compact('active_task', 'tasks'));
    }

    public function getTasks(): \Illuminate\Support\Collection
    {
        if (Auth::guest() || empty(Auth()->user()?->employee)) {
            return collect([]);
        }

        $tasks = Task::query()
            ->accessControlled()
            ->notStopped()
            ->with('project', 'time_entries')
            ->withSum('time_entries', 'duration')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn (Task $task) => new TaskTimerDTO($task));

        return $tasks;
    }

    public function startTask(int $id)
    {
        TaskService::startTask($id);
    }

    public function pauseTask(int $id)
    {
        TaskService::pauseTask($id);
    }

    public function stopTask(int $id)
    {
        TaskService::stopTask($id);
    }
}
