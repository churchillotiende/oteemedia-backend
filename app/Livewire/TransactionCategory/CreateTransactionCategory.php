<?php

namespace App\Livewire\TransactionCategory;

use App\Models\TransactionCategory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateTransactionCategory extends Component
{
    public $name;

    public $notes;

    public function submit()
    {
        $data = $this->validate([
            'name' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            $transactionCategory = TransactionCategory::create($data);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        session()->flash('success', 'Transaction Category created successfully!');

        return redirect()->route('transaction-categories.index');
    }

    public function render()
    {
        return view('livewire.transaction-category.create-transaction-category');
    }
}
