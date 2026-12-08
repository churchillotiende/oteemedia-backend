<?php

namespace App\Livewire\Requisitions\Accounts;

use App\Models\Requisitions\TravelRequisition;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ListTravelRequisitions extends Component
{
    public ?string $search;

    public function render()
    {
        $requisitions = TravelRequisition::query()
            ->where('approved_by_procurement', true)
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_no', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.requisitions.accounts.list-travel-requisitions', compact('requisitions'));
    }
}
