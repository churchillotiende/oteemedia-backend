<?php

namespace App\Livewire\Reports;

use App\Mail\TaskReportMail;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class PartnerTaskReport extends Component
{
    public $projects;

    public $partner;

    public $projectNames;

    public $selectedProject;

    public $existingTasks;

    public $selectedTask;

    public $selectedStatus;

    public $existingStatus;

    public function mount()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $this->projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();

        $projectIds = $this->projects->pluck('id')->toArray();

        $this->existingTasks = Task::whereIn('project_id', $projectIds)->pluck('name')->all();

        $this->existingStatus = Task::whereIn('project_id', $projectIds)->pluck('status')->unique()->all();

        $tasks = Task::with('project')->whereIn('project_id', $projectIds)->get();

        $this->projectNames = [];

        foreach ($tasks as $task) {
            $projectNames = $task->project->pluck('name')->toArray();

            // Concatenate partner names into the overall array
            $this->projectNames = array_merge($this->projectNames, $projectNames);
        }
        // Make the array unique
        $this->projectNames = array_unique($this->projectNames);
        // dd($this->projectNames);
    }

    public function sendEmail()
    {
        Log::info('Hit Send Email');
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $this->projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();

        $projectIds = $this->projects->pluck('id')->toArray();

        $tasks = Task::with('project')
            ->whereIn('project_id', $projectIds)
            ->get();

        $pdfContent = Pdf::loadView('livewire.printables.task_report', [
            'tasks' => $tasks,
        ]);
        Log::info('Hit Send Email1');
        Mail::to('derrickmbugua50@gmail.com')->send(new TaskReportMail(
            $pdfContent
        ));
        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('partner.task-report');
    }

    public function exportPdf()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $this->projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();

        $projectIds = $this->projects->pluck('id')->toArray();

        $tasks = Task::with('project')
            ->whereIn('project_id', $projectIds)
            ->get();

        $pdfContent = Pdf::loadView('livewire.printables.task_report', [
            'tasks' => $tasks,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Tasks.pdf'
        );
    }

    public function render()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $this->projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();

        $projectIds = $this->projects->pluck('id')->toArray();

        // $tasks = Task::with('project')
        //     ->whereIn('project_id', $projectIds)
        //     ->paginate(10);

        $query = Task::with('project')
            ->whereIn('project_id', $projectIds)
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

        return view('livewire.reports.partner-task-report', compact('tasks'));
    }
}
