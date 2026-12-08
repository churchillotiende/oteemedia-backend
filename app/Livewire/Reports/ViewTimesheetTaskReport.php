<?php

namespace App\Livewire\Reports;

use App\Mail\TimesheetTaskMail;
use App\Models\Project;
use App\Models\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ViewTimesheetTaskReport extends Component
{
    public $project_id;

    public $duration;

    public $taskNames;

    public $selectedTask;

    public $start_date;

    public $end_date;

    public $totalDuration;

    public ?array $emails;

    public $user_id;

    public function mount(?int $id, ?int $user_id)
    {
        $this->project_id = $id;

        $this->user_id = $user_id;

        $tasks = Task::query()
            ->accessControlled()
            ->where('project_id', $this->project_id)
            ->where('user_id', $this->user_id)
            ->get();

        $this->taskNames = $tasks->pluck('name')->unique()->all();
    }

    public function render()
    {
        $project = Project::query()
            ->findOrFail($this->project_id);

        $tasks = $project->tasks()->whereHas('time_entries', function ($query) {
            $query->where('duration', '>', 0);

            if ($this->start_date && $this->end_date) {
                $query->whereBetween('tasks.created_at', [
                    Carbon::parse($this->start_date)->startOfDay(),
                    Carbon::parse($this->end_date)->endOfDay(),
                ]);
            }

        })->when($this->selectedTask, function ($query, $task) {
            $query->where('name', $task);
        })
            ->accessControlled()
            ->where('user_id', $this->user_id)
            ->get()->map(function ($task) {
                $duration = $task->time_entries->sum('duration');

                return [
                    'name' => $task->name, // Adjust the column name accordingly
                    'project_name' => $task->project?->name,
                    'duration' => $duration,
                ];
            });

        $this->totalDuration = $tasks->sum('duration');

        // return view('livewire.your-component', [
        //     'tasks' => $tasks,
        //     'taskNames' => $project->tasks()->pluck('name')->unique()->toArray(),
        // ]);

        return view('livewire.reports.view-timesheet-task-report', compact('tasks'));
    }

    public function sendEmails()
    {
        $this->validate([
            'emails' => 'required|array|min:1',
            'emails.*' => 'required|string|email',
        ], [
            'emails.*.required' => 'This field is required',
            'emails.*.email' => 'Email Address #:position is invalid',
        ]);
        Log::info('Hit Send Email');
        $project = Project::findOrFail($this->project_id);
        $tasks = $project->tasks()->with('project')
            ->where('user_id', $this->user_id)
            ->get()->filter(function ($task) {
                $duration = $task->time_entries->sum('duration');

                return $duration > 0;
            })->map(function ($task) {
                $duration = $task->time_entries->sum('duration');

                return [
                    'project_name' => $task->project?->name, // Project name added
                    'task_name' => $task->name,
                    'duration' => $duration,
                ];
            });
        // dd($tasks);

        $pdfContent = Pdf::loadView('livewire.printables.timesheet_task_report', [
            'tasks' => $tasks,
        ]);
        Log::info('Hit Send Email1');
        foreach ($this->emails as $email) {
            Mail::to($email)->send(new TimesheetTaskMail(
                $pdfContent
            ));
        }

        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('report.timesheet.tasks', $this->project_id);
    }

    public function addEmail(): void
    {
        $this->emails[] = '';
    }

    public function removeEmails(int $idx): void
    {
        array_splice($this->emails, $idx, 1);
    }

    public function exportPdf()
    {
        $project = Project::findOrFail($this->project_id);
        $tasks = $project->tasks()->with('project')
            ->when($this->selectedTask, function ($query, $task) {
                // Filter by task name if a task is selected
                $query->where('name', $task);
            })
            ->when(! empty($this->start_date) && ! empty($this->end_date), function ($q) {
                $q->whereBetween('tasks.created_at', [
                    Carbon::parse($this->start_date)->startOfDay(),
                    Carbon::parse($this->end_date)->endOfDay(),
                ]);
            })
            ->where('user_id', $this->user_id)
            ->get()->filter(function ($task) {
                $duration = $task->time_entries->sum('duration');

                return $duration > 0;
            })->map(function ($task) {
                $duration = $task->time_entries->sum('duration');

                return [
                    'project_name' => $task->project->name, // Project name added
                    'task_name' => $task->name,
                    'duration' => $duration,
                ];
            });
        $pdfContent = Pdf::loadView('livewire.printables.timesheet_task_report', [
            'tasks' => $tasks,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Timesheet-tasks.pdf'
        );
    }
}
