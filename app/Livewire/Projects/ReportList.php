<?php

namespace App\Livewire\Projects;

use App\Mail\ProjectReportMail;
use App\Models\Asset;
use App\Models\Budget;
use App\Models\Project;
use App\Models\Task;
use App\Models\TimeEntry;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ReportList extends Component
{
    public $tasks;

    public $projects;

    public $timesheet;

    public $budgets;

    public $assets;

    public function mount()
    {
        $this->tasks = Task::with('project')->get();
        $this->projects = Project::with('donors', 'partners', 'thematicArea')->orderBy('name')->get();
        $this->timesheet = TimeEntry::with('user', 'projects')->get();
        // Group by user_id and project_id and calculate the total duration
        $this->timesheet = $this->timesheet->groupBy(['user_id', 'project_id'])
            ->map(function ($entries) {

                $firstEntry = $entries->first();
                $firstRecord = $firstEntry->first();

                // dd($firstRecord);
                return [
                    'user_id' => optional($firstRecord)->user_id,
                    'employee_name' => optional($firstRecord)->user->first_name,
                    'project_id' => optional($firstRecord)->projects[0]->project_id,
                    'project_name' => optional($firstRecord)->projects[0]->name,
                    'total_duration' => $firstEntry->sum('duration'),
                ];
            })->values();
        $projectIds = Project::distinct()->pluck('id');

        $this->budgets = Budget::whereIn('project_id', $projectIds)->with('project')->get();
        $this->assets = Asset::all();

        // dd($this->assets);
    }

    public function downloadProjectReportPdf()
    {
        Log::info('Hit pdf');
        $projects = Project::with('donors', 'partners', 'thematicArea')->orderBy('name')->get();
        $pdf = Pdf::loadView('livewire.printables.project_report', [
            'projects' => $projects,
        ]);

        return $pdf->download('projects-report.pdf');
    }

    public function sendProjectReportEmail()
    {
        Log::info('Hit Send Email');
        $projects = Project::with('donors', 'partners', 'thematicArea')->orderBy('name')->get();
        $pdfContent = Pdf::loadView('livewire.printables.project_report', [
            'projects' => $projects,
        ]);
        Log::info('Hit Send Email1');
        Mail::to('derrickmbugua50@gmail.com')->send(new ProjectReportMail(
            $pdfContent
        ));
        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('project.report');
    }

    public function render()
    {
        return view('livewire.projects.report-list');
    }
}
