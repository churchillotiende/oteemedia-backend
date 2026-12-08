<?php

namespace App\Livewire\TransactionCategory;

use App\Models\TransactionCategory as ModelsTransactionCategory;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class TransactionCategory extends Component
{
    use WithPagination;

    public ?string $search;

    public function render()
    {

        $transactionCategories = ModelsTransactionCategory::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.transaction-category.transaction-category', compact('transactionCategories'));
    }
}
