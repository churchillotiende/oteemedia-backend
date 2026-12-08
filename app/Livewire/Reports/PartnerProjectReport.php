<?php

namespace App\Livewire\Reports;

use App\Mail\ProjectReportMail;
use App\Models\Partner;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class PartnerProjectReport extends Component
{
    public $partner;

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
        $this->existingProjects = Project::pluck('name')->all();

        $this->existingStatus = Project::pluck('status')->all();

        $projects = Project::with('donors', 'partners', 'thematicAreas')
            ->orderBy('name')->get();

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

    public function sendEmail()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();
        Log::info('Hit Send Email');
        $pdfContent = Pdf::loadView('livewire.printables.project_report', [
            'projects' => $projects,
        ]);
        Log::info('Hit Send Email1');
        Mail::to('derrickmbugua50@gmail.com')->send(new ProjectReportMail(
            $pdfContent
        ));
        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('partner.project-reports');
    }

    public function exportPdf()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();

        $pdfContent = Pdf::loadView('livewire.printables.project_report', [
            'projects' => $projects,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Projects.pdf'
        );
    }

    public function render()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        // $projects = Project::with(['donors', 'partners', 'thematicAreas'])
        //     ->whereHas('partners', function ($query) {
        //         $query->where('partner_id', $this->partner->id);
        //     })
        //     ->orderBy('name')
        //     ->paginate(10);

        $query = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name');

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

        return view('livewire.reports.partner-project-report', compact('projects'));
    }
}
