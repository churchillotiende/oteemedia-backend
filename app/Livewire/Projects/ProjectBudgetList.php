<?php

namespace App\Livewire\Projects;

use App\Models\Budget as ModelsBudget;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectBudgetList extends Component
{
    use WithPagination;

    public $search;

    public function delete($id)
    {
        $budget = ModelsBudget::findOrFail($id);
        $budget->items()->delete();
        $budget->delete();

        return redirect()->route('budgets.index')->with('message.success', 'Budget deleted successfully!');
    }

    public function render()
    {
        $budgets = ModelsBudget::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->with('project')
            ->paginate(10);

        return view('livewire.projects.project-budget-list', compact('budgets'));
    }
}
