<?php

namespace App\Livewire\Requisitions;

use App\Models\Requisition;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class RequisitionsForAccounts extends Component
{
    use WithPagination;

    public ?string $search;

    public function render()
    {
        $requisitions = Requisition::query()
            ->where('approved_by_procurement', true)
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_no', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.requisitions.requisitions-for-accounts', compact('requisitions'));
    }
}
