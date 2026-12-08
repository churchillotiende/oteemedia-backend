<?php

namespace App\Livewire\TransactionCategory;

use App\Models\TransactionCategory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditTransactionCategory extends Component
{
    public $name;

    public $notes;

    public $transactionCategory;

    public $transactionCategoryId;

    public function mount($id)
    {
        $this->transactionCategory = TransactionCategory::findOrFail($id);
        $this->name = $this->transactionCategory->name;
        $this->notes = $this->transactionCategory->notes;
        $this->transactionCategoryId = $this->transactionCategory->id;
    }

    public function submit()
    {
        $data = $this->validate([
            'name' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $this->transactionCategory->name = $this->name;
            $this->transactionCategory->notes = $this->notes;
            $this->transactionCategory->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        session()->flash('success', 'Transaction Category updated successfully!');

        return redirect()->route('transaction-categories.index');
    }

    public function render()
    {
        return view('livewire.transaction-category.edit-transaction-category');
    }
}
