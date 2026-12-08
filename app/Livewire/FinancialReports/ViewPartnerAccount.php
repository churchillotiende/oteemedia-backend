<?php

namespace App\Livewire\FinancialReports;

use Illuminate\Support\Collection;
use Livewire\Component;

class ViewPartnerAccount extends Component
{
    public $partner;

    public ?array $grants;

    public ?Collection $projects;

    public ?array $statementOnAccount;

    public function mount($id)
    {

        $this->partner = \App\Models\Partner::findOrFail($id);
        $this->projects = $this->partner->projects;
    }

    public function render()
    {
        return view('livewire.financial-reports.view-partner-account');
    }
}
