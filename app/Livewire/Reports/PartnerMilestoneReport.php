<?php

namespace App\Livewire\Reports;

use App\Mail\MilestoneMail;
use App\Models\Milestone;
use App\Models\Partner;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class PartnerMilestoneReport extends Component
{
    public $existingMilestones;

    public $projectNames;

    public $selectedProject;

    public $selectedMilestone;

    public $partner;

    public $projects;

    public function mount()
    {
        $this->existingMilestones = Milestone::with('project')->orderBy('name')
            ->pluck('name')
            ->all();

        $milestones = Milestone::with('project')->orderBy('name')->paginate(10);

        $this->projectNames = [];

        foreach ($milestones as $milestone) {
            $projectNames = $milestone->project->pluck('name')->toArray();

            // Concatenate partner names into the overall array
            $this->projectNames = array_merge($this->projectNames, $projectNames);
        }
        // Make the array unique
        $this->projectNames = array_unique($this->projectNames);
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

        // $milestones = Milestone::with('project')->orderBy('name')
        // ->whereIn('project_id', $projectIds)
        // ->paginate(10);

        $query = Milestone::with('project')->orderBy('name')
            ->whereIn('project_id', $projectIds);

        if ($this->selectedProject) {
            $query->whereHas('project', function ($q) {
                $q->where('name', $this->selectedProject);
            });
        } elseif ($this->selectedMilestone) {
            $query->where('name', $this->selectedMilestone);
        }

        $milestones = $query->paginate(10);

        return view('livewire.reports.partner-milestone-report', compact('milestones'));
    }

    public function sendEmail()
    {
        Log::info('Hit Send Email');
        $milestones = Milestone::with('project')->orderBy('name')->get();
        $pdfContent = Pdf::loadView('livewire.printables.milestone_report', [
            'milestones' => $milestones,
        ]);
        Log::info('Hit Send Email1');
        Mail::to('derrickmbugua50@gmail.com')->send(new MilestoneMail(
            $pdfContent
        ));
        Log::info('Hit Send Email2');
        session()->flash('message.success', 'Email sent successfully');

        return redirect()->route('partner.milestone-report');
    }

    public function exportPdf()
    {
        $milestones = Milestone::with('project')->orderBy('name')->get();
        $pdfContent = Pdf::loadView('livewire.printables.milestone_report', [
            'milestones' => $milestones,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Milestones.pdf'
        );
    }
}
