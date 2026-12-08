<?php

namespace App\Livewire\Reports;

use App\Mail\TaskReportMail;
use App\Models\Task;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class TaskReport extends Component
{
    use WithPagination;

    public $projectNames;

    public $selectedProject;

    public $existingTasks;

    public $selectedTask;

    public $selectedStatus;

    public $existingStatus;

    public function mount()
    {
        $this->existingTasks = Task::pluck('name')->all();

        $this->existingStatus = Task::pluck('status')->unique()->all();

        $tasks = Task::with('project')->get();

        $this->projectNames = [];

        foreach ($tasks as $task) {
            $projectNames = $task->project?->pluck('name')->toArray() ?? [];

            // Concatenate partner names into the overall array
            $this->projectNames = array_merge($this->projectNames ?? [], $projectNames);
        }
        // Make the array unique
        $this->projectNames = array_unique($this->projectNames);
        // dd($this->projectNames);
    }

    public function render()
    {
        $query = Task::query()
            ->with('project')
            ->when(! Auth::user()->hasPermissionTo('tasks.view') && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('user_id', $user->id);
            })
            ->when(! Auth::user()->hasPermissionTo('tasks.view') && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's tasks, and they are not an employee
                $q->where('id', -1);
            })
            ->orderBy('name');

        if ($this->selectedProject) {
            $query->whereHas('project', function ($q) {
                $q->where('name', $this->selectedProject);
            });
        } elseif ($this->selectedTask) {
            $query->where('name', $this->selectedTask);
        } elseif ($this->selectedStatus) {
            $query->where('status', $this->selectedStatus);
        }

        $tasks = $query->paginate(10);

        return view('livewire.reports.task-report', compact('tasks'));
    }

    public function sendEmail()
    {
        Log::info('Hit Send Email');
        $tasks = Task::with('project')->get();
        $pdfContent = Pdf::loadView('livewire.printables.task_report', [
            'tasks' => $tasks,
        ]);
        Log::info('Hit Send Email1');
        Mail::to('derrickmbugua50@gmail.com')->send(new TaskReportMail(
            $pdfContent
        ));
        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('report.tasks');
    }

    public function exportPdf()
    {
        $tasks = Task::with('project')->get();
        $pdfContent = Pdf::loadView('livewire.printables.task_report', [
            'tasks' => $tasks,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Tasks.pdf'
        );
    }
}
