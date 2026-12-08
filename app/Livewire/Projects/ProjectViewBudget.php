<?php

namespace App\Livewire\Projects;

use App\Models\Budget;
use App\Models\BudgetApproval;
use Livewire\Component;

class ProjectViewBudget extends Component
{
    public ?Budget $budget;

    public ?int $budget_id;

    public ?int $approved_by;

    public function mount($id)
    {
        $this->budget = Budget::findOrFail($id);
    }

    public function rules(): array
    {
        return [
            'budget_id' => 'numeric',
            'approved_by' => 'numeric|unique:budgets,id',
        ];
    }

    public function messages(): array
    {
        return [
            'approved_by' => 'You cannot approve this budget twice',
            // 'date' => 'This field is required',
            // 'priority' => 'This field is required',
            // 'fields.*.item.required' => 'The field item is required',
            // 'fields.*.quantity.required' => 'The field quantity is required',
        ];
    }

    public function approveBudget($id)
    {
        // $this->validate();

        BudgetApproval::create([
            'budget_id' => $this->budget->id,
            'approved_by' => auth()->user()->id,
        ]);

        return redirect()->route('budget.view', $this->budget->id)->with('message.success', 'Budget has been approved  successfully!');
    }

    public function render()
    {
        return view('livewire.projects.project-view-budget');
    }
}
