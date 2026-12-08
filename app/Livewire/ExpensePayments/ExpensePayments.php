<?php

namespace App\Livewire\ExpensePayments;

use App\Models\Expense;
use App\Models\ExpensePayment;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class ExpensePayments extends Component
{
    use WithPagination;

    public ?string $search;

    public ?Collection $suppliers;

    public function suppliers(): Collection
    {
        $suppliers = Supplier::query()->select('id', 'name')->get();

        return $suppliers;
    }

    public function expenses(): Builder|Expense
    {
        $querySet = Expense::query();

        return $querySet;
    }

    public function mount()
    {
        $this->suppliers = $this->suppliers();
    }

    public function delete($id)
    {
        $expensePayment = ExpensePayment::findOrFail($id);
        $expensePayment->delete();

        return redirect()->route('expenses-payments.index')->with('message.success', 'Expense Payment has beeen deleted successfully');
    }

    public function render()
    {
        $expenses = $this->expenses()->paginate(10);

        $total = Expense::sum('amount');

        $expenses = Expense::query()->paginate(10);

        $a = [];

        foreach ($expenses as $value) {
            array_push($a, $value->paid());
        }

        $paid = array_sum($a);

        $outstanding = $total - $paid;

        return view('livewire.expense-payments.expense-payments', compact('expenses', 'total', 'paid', 'outstanding'));
    }
}
