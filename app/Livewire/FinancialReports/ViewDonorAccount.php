<?php

namespace App\Livewire\FinancialReports;

use App\Models\Donor;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Shared\SystemCode;
use App\Services\FinancialReports\DonorAccountService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class ViewDonorAccount extends Component
{
    public $donor;

    public array $statementOnAccount = [];

    public ?array $groupTotals = [];

    public ?array $grandTotals = [];

    public ?string $startDate;

    public ?string $endDate;

    public ?int $projectId = null;

    public ?int $subProjectId = null;

    public ?int $system_code_id = null;

    public ?string $type = '';

    public ?Collection $projects;

    public ?COllection $subProjects;

    public ?Collection $codes;

    private $donorAccountService;

    public function mount($id)
    {
        $this->donor = Donor::findOrFail($id);
        $this->fetchDetails();
        $this->donorAccountService = app(DonorAccountService::class);
        $this->startDate = '';
        $this->endDate = '';
    }

    public function fetchDetails()
    {
        $this->projects = Project::all();
        $this->subProjects = SubProject::all();
        $this->codes = SystemCode::all();
    }

    public function render()
    {
        $filters = [
            'donor_id' => $this->donor->id,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'projectId' => $this->projectId,
            'subProjectId' => $this->subProjectId,
            'system_code_id' => $this->system_code_id,
            'type' => $this->type,
        ];

        $transactions = $this->donorAccountService->fetchTransactions($filters);
        $totals = $this->donorAccountService->groupAndCalculateTotals($transactions);

        $this->statementOnAccount = $totals['statementOnAccount'];
        $this->groupTotals = $totals['groupTotals'];
        $this->grandTotals = $totals['grandTotals'];

        return view('livewire.financial-reports.view-donor-account', [
            'groups' => $this->statementOnAccount,
            'groupTotals' => $this->groupTotals,
            'grandTotals' => $this->grandTotals,
        ]);
    }
}
