<?php

namespace App\Livewire\Bills;

use App\Models\Bill;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Bills extends Component
{
    use WithPagination;

    public ?string $search;

    public function render()
    {
        // $bills = Bill::query()
        //     ->orderByDesc('id')
        //     ->when(
        //         !empty($this->search),
        //         fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
        //     )
        //     ->paginate(10);

        // return view('livewire.bills.bills', compact('bills'));
        return view('livewire.bills.bills');
    }
}
