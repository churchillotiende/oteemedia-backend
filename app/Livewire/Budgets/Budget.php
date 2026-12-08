<?php

namespace App\Livewire\Budgets;

use App\Models\Budget as ModelsBudget;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Budget extends Component
{
    use WithPagination;

    public ?string $search;

    public ?int $department_id;

    public ?int $project_id;

    public ?string $status;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $budget = ModelsBudget::findOrFail($this->deleteId);
        $budget->items()->delete();
        $budget->delete();

        return redirect()->route('budgets.index')->with('message.success', 'Budget deleted successfully!');
    }

    public function render()
    {
        $departments = Department::all();

        $projects = Project::all();

        $budgets = ModelsBudget::query()
            ->orderByDesc('id')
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

        return view('livewire.budgets.budget', compact('budgets', 'departments', 'projects'));
    }
}
