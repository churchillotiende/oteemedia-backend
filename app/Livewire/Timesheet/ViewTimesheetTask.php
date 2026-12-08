<?php

namespace App\Livewire\Timesheet;

use App\DTOs\TaskTimerDTO;
use App\Models\Task;
use App\Models\TimeEntry;
use App\Services\Projects\TaskService;
use App\Traits\Shared\HasActiveTimeEntry;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class ViewTimesheetTask extends Component
{
    use HasActiveTimeEntry;
    use WithPagination;

    public $projectId;

    public $endTime;

    public $duration;

    public $selectedProject = [];

    public $project_id;

    public $dates;

    public $timeEntries;

    public $selectedWeek;

    public $task_id;

    public function mount()
    {
        $this->selectedWeek = Carbon::now()->startOfWeek(); // Ensure this is set before generateDates

        $this->dates = $this->generateDates();
        $this->timeEntries = TimeEntry::query()
            ->with('tasks.project', 'projects')
            ->where('user_id', auth()->user()->id)
            ->get()
            ->map(function ($entry) {
                return $entry->toArray();
            })
            ->toArray(); // Convert to array
    }

    public function generateDates()
    {
        $dates = [];
        $startDate = $this->selectedWeek;
        for ($i = 0; $i < 7; $i++) {
            $dates[] = $startDate->copy()->addDays($i);
        }

        return $dates;
    }

    public function showPreviousWeek()
    {
        $this->selectedWeek = $this->selectedWeek->copy()->subWeek();
        $this->dates = $this->generateDates();
    }

    public function showNextWeek()
    {
        $this->selectedWeek = $this->selectedWeek->copy()->addWeek();
        $this->dates = $this->generateDates();
    }

    public function render()
    {
        $active_task = TaskService::getActiveTask();

        $tasks = $this->getTasks();
        $projects = $tasks->pluck('project')->unique('id')->values();

        return view('livewire.timesheet.view-timesheet-task', compact('tasks', 'projects', 'active_task'));
    }

    public function getTasks()
    {
        if (Auth::guest() || empty(Auth()->user()?->employee)) {
            return new LengthAwarePaginator([], 0, 10); // Empty paginated result
        }

        $query = Task::query()
            ->accessControlled()
            ->notStopped()
            ->with('project', 'time_entries')
            ->withSum('time_entries', 'duration')
            ->when(! empty($this->project_id), function (Builder $query) {
                $query->where('project_id', $this->project_id);
            })
            ->when(! empty($this->task_id), function (Builder $query) {
                $query->where('id', $this->task_id);
            })
            ->orderBy('project_id')
            ->orderByDesc('id');

        $tasks = $query->paginate(10)->withQueryString()->through(fn (Task $task) => new TaskTimerDTO($task));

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

    public function calculateTaskTime($task, $date)
    {
        $formattedDate = $date->format('Y-m-d');
        $dailyEntries = collect($this->timeEntries)->filter(function ($timeEntry) use ($formattedDate, $task) {
            $entryDate = date('Y-m-d', strtotime($timeEntry['end_time']));

            return $entryDate == $formattedDate && in_array($task->id, array_column($timeEntry['tasks'], 'id'));
        });

        $totalDuration = $dailyEntries->sum('duration');

        return gmdate('H:i', $totalDuration * 60); // Convert minutes to hours and minutes
    }

    public function calculateTotalTime($task)
    {
        $totalTime = collect($this->timeEntries)
            ->filter(function ($timeEntry) use ($task) {
                return isset($timeEntry['tasks']) && in_array($task->id, array_column($timeEntry['tasks'], 'id'));
            })
            ->sum('duration');

        return gmdate('H:i', $totalTime * 60); // Convert minutes to hours and minutes
    }
}
