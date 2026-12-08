<?php

namespace App\Livewire\Expenses;

use App\Models\Expense;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Expenses extends Component
{
    use WithPagination;

    public ?string $search;

    public ?int $supplier_id;

    public ?string $reference_type;

    public function render()
    {
        $suppliers = Supplier::all();

        $expenses = Expense::query()
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->supplier_id),
                fn (Builder $q) => $q->where('supplier_id', 'like', "%{$this->supplier_id}%")
            )
            ->when(
                ! empty($this->reference_type),
                fn (Builder $q) => $q->where('reference_type', 'like', "%{$this->reference_type}%")
            )
            ->withSum('expensePayments', 'amount')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.expenses.expenses', compact('expenses', 'suppliers'));
    }

    public function delete($id)
    {
        Expense::findOrFail($id)->delete();

        return redirect()->route('expenses.index')->with('message.success', 'Expense has been deleted successfully');
    }
}
