<?php

namespace App\Livewire\Reports;

use App\Mail\ProjectReportMail;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectReport extends Component
{
    use WithPagination;

    public $existingProjects;

    public $selectedProject;

    public $existingPartner;

    public $partnerNames;

    public $selectedPartner;

    public $existingStatus;

    public $selectedStatus;

    public $donorNames;

    public $selectedDonor;

    public $thematicAreaNames;

    public $selectedThematicArea;

    public function mount()
    {
        $this->existingProjects = Project::select('name')->distinct()->pluck('name')->all();

        $this->existingStatus = Project::select('status')->distinct()->pluck('status')->all();

        $projects = Project::with('donors', 'partners', 'thematicAreas')->orderBy('name')->get();

        $this->partnerNames = [];

        // Accessing partner names for each project
        foreach ($projects as $project) {
            $partnerNames = $project->partners->pluck('name')->toArray();

            // Concatenate partner names into the overall array
            $this->partnerNames = array_merge($this->partnerNames, $partnerNames);
        }
        // Make the array unique
        $this->partnerNames = array_unique($this->partnerNames);

        $this->donorNames = [];

        foreach ($projects as $project) {
            $donorNames = $project->donors->pluck('name')->toArray();

            $this->donorNames = array_merge($this->donorNames, $donorNames);
        }

        $this->donorNames = array_unique($this->donorNames);

        $this->thematicAreaNames = [];

        foreach ($projects as $project) {
            $thematicAreaNames = $project->thematicAreas->pluck('title')->toArray();

            $this->thematicAreaNames = array_merge($this->thematicAreaNames, $thematicAreaNames);
        }

        // Make the array unique
        $this->thematicAreaNames = array_unique($this->thematicAreaNames);
    }

    public function render()
    {
        $employee = auth()->user()->employee;
        // dd($employee);
        if (isset($employee)) {
            $loggedInEmployee = auth()->user()->id;

            $query = Project::with('donors', 'partners', 'thematicAreas', 'employees')
                ->whereHas('employees', function ($query) use ($loggedInEmployee) {
                    $query->where('employees.employee_id', $loggedInEmployee);
                })
                ->orderBy('name');
            // dd($projects);
        }
        $query = Project::with('donors', 'partners', 'thematicAreas')->orderBy('name');

        if ($this->selectedProject) {
            $query->where('name', $this->selectedProject);
        } elseif ($this->selectedPartner) {
            $query->whereHas('partners', function ($q) {
                $q->where('name', $this->selectedPartner);
            });
        } elseif ($this->selectedStatus) {
            $query->where('status', $this->selectedStatus);
        } elseif ($this->selectedDonor) {
            $query->whereHas('donors', function ($q) {
                $q->where('name', $this->selectedDonor);
            });
        } elseif ($this->selectedThematicArea) {
            $query->whereHas('thematicAreas', function ($q) {
                $q->where('title', $this->selectedThematicArea);
            });
        }

        $projects = $query->paginate(10);

        return view('livewire.reports.project-report', compact('projects'));
    }

    public function sendEmail()
    {
        Log::info('Hit Send Email');
        $projects = Project::with('donors', 'partners', 'thematicAreas')->orderBy('name')->get();
        $pdfContent = Pdf::loadView('livewire.printables.project_report', [
            'projects' => $projects,
        ]);
        Log::info('Hit Send Email1');
        Mail::to('derrickmbugua50@gmail.com')->send(new ProjectReportMail($pdfContent));
        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('report.project');
    }

    public function exportPdf()
    {
        $projects = Project::with('donors', 'partners', 'thematicAreas')
            ->when(! empty($this->selectedProject), function ($query) {
                $query->where('name', $this->selectedProject);
            })
            ->when(! empty($this->selectedPartner), function ($query) {
                $query->whereHas('partners', function ($q) {
                    $q->where('name', $this->selectedPartner);
                });
            })
            ->when(! empty($this->selectedStatus), function ($query) {
                $query->where('status', $this->selectedStatus);
            })
            ->when(! empty($this->selectedDonor), function ($query) {
                $query->whereHas('donors', function ($q) {
                    $q->where('name', $this->selectedDonor);
                });
            })
            ->when(! empty($this->selectedThematicArea), function ($query) {
                $query->whereHas('thematicAreas', function ($q) {
                    $q->where('title', $this->selectedThematicArea);
                });
            })
            ->orderBy('name')
            ->get();
        $pdfContent = Pdf::loadView('livewire.printables.project_report', [
            'projects' => $projects,
        ])->output();

        return response()->streamDownload(fn () => print $pdfContent, 'Projects.pdf');
    }
}
