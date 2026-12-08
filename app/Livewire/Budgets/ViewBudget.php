<?php

namespace App\Livewire\Budgets;

use App\Models\Budget;
use App\Models\BudgetApproval;
use App\Models\User;
use App\Notifications\BudgetApprovedByAccounts;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;

class ViewBudget extends Component
{
    public ?Budget $budget;

    public ?int $budget_id;

    public $status;

    public $status_notes;

    public function mount($id)
    {
        $this->budget = Budget::findOrFail($id);
        $this->budget_id = $this->budget->id;
    }

    public function render()
    {
        return view('livewire.budgets.view-budget');
    }

    public function rules(): array
    {
        return [
            'status' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'This field is required.',
        ];
    }

    public function changeBudgetStatus()
    {
        $this->validate();
        $exists = BudgetApproval::where([
            'budget_id' => $this->budget->id,
            'user_id' => auth()->user()->id,
        ])->first();

        if ($exists) {
            return redirect()->route('procurement-budgets.view', $this->budget->id)->with('message.danger', 'You have already approved this budget.');
        }

        try {
            DB::beginTransaction();
            $employee = auth()->user()->employee;
            BudgetApproval::create([
                'budget_id' => $this->budget->id,
                'user_id' => auth()->user()->id,
                'department' => $employee?->department,
                'status' => $this->status,
                'notes' => $this->status_notes,
            ]);

            Budget::where('id', $this->budget->id)->update(['approved_by_procurement' => true]);

            $allowedUsers = User::permission(['budgets.update', 'budgets.view', 'budgets.approve'])->get();
            Notification::send($allowedUsers, new BudgetApprovedByAccounts($this->budget, $this->status));
            DB::commit();

            return redirect()->route('procurement-budgets.view', $this->budget->id)->with('message.success', 'You have approved this budget.');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    // public function approveBudget($id)
    // {
    //     $exists = BudgetApproval::where([
    //         'budget_id' => $this->budget->id,
    //         'approved_by' => auth()->user()->id,
    //     ])->first();

    //     if ($exists) {
    //         return redirect()->route('budget.view', $this->budget->id)->with('message.danger', 'You have already approved this budget.');
    //     }

    //     BudgetApproval::create([
    //         'budget_id' => $this->budget->id,
    //         'approved_by' => auth()->user()->id,
    //     ]);

    //     return redirect()->route('budget.view', $this->budget->id)->with('message.success', 'Budget has been approved  successfully!');
    // }
}
