<?php

namespace App\Livewire\FinancialReports\Donors;

use App\Models\Project;
use Illuminate\Support\Collection;
use Livewire\Component;

class ShowDonorProject extends Component
{
    public ?Project $project;

    public ?Collection $expensePayments;

    public ?Collection $invoicePayments;

    public $subProjects;

    public function mount(int $project_id)
    {
        $this->project = Project::with(['expensePayments', 'invoicePayments', 'subProjects'])
            ->findOrFail($project_id);
        $this->loadProjectDetails();
    }

    public function loadProjectDetails()
    {
        $this->expensePayments = $this->project->expensePayments;
        $this->invoicePayments = $this->project->invoicePayments;
        $this->subProjects = $this->project->subProjects;
    }

    public function render()
    {
        return view('livewire.financial-reports.donors.show-donor-project', [
            'project' => $this->project,
            'expensePayments' => $this->expensePayments,
            'invoicePayments' => $this->invoicePayments,
            'subProjects' => $this->subProjects,
        ]);
    }
}
