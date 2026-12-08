<?php

namespace App\Livewire\Budgets;

use App\Models\Budget;
use App\Models\Budget as ModelsBudget;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class BudgetForDirectors extends Component
{
    public ?Budget $budget;

    public ?int $budget_id;

    public ?string $search;

    public $department_id;

    public $project_id;

    public $status;

    public function render()
    {
        $departments = Department::all();

        $projects = Project::all();

        $budgets = ModelsBudget::query()
            ->orderByDesc('id')
            ->where('approved_by_accounts', true)
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->department_id),
                fn (Builder $q) => $q->where('department_id', 'like', "%{$this->department_id}%")
            )
            ->when(
                ! empty($this->project_id),
                fn (Builder $q) => $q->where('project_id', 'like', "%{$this->project_id}%")
            )
            ->when(
                ! empty($this->status),
                fn (Builder $q) => $q->where('status', 'like', "%{$this->status}%")
            )
            ->paginate(10);

        return view('livewire.budgets.budget-for-directors', compact('budgets', 'departments', 'projects'));
    }
}
