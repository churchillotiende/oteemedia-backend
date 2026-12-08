<?php

namespace App\Livewire\FinancialReports;

use App\Models\Donor;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class DonorReports extends Component
{
    use WithPagination;

    public ?string $search;

    public function render()
    {
        $donors = Donor::query()
            ->with('thematicAreas')
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.financial-reports.donor-reports', compact('donors'));
    }
}
