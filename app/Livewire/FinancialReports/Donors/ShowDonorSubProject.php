<?php

namespace App\Livewire\FinancialReports\Donors;

use App\Models\Projects\SubProject;
use Illuminate\Support\Collection;
use Livewire\Component;

class ShowDonorSubProject extends Component
{
    public ?SubProject $project;

    public ?Collection $expensePayments;

    public ?Collection $invoicePayments;

    public function mount(int $sub_project_id)
    {
        $this->project = SubProject::with(['expensePayments', 'invoicePayments'])->findOrFail($sub_project_id);
        $this->loadProjectDetails();
    }

    public function loadProjectDetails()
    {
        $this->expensePayments = $this->project->expensePayments;
        $this->invoicePayments = $this->project->invoicePayments;
    }

    public function render()
    {
        return view('livewire.financial-reports.donors.show-donor-sub-project', [
            'project' => $this->project,
            'expensePayments' => $this->expensePayments,
            'invoicePayments' => $this->invoicePayments,
        ]);
    }
}
