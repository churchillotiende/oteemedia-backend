<?php

namespace App\Livewire\FinancialReports;

use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ViewProjectReports extends Component
{
    public ?string $search;

    public function render()
    {
        $projects = Project::query()
            ->with('expenses')
            ->with('expensePayments')
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        // dd($projects);
        return view('livewire.financial-reports.view-project-reports', compact('projects'));
    }
}
