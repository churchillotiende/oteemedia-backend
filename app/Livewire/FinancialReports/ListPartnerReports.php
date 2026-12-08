<?php

namespace App\Livewire\FinancialReports;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Livewire\Component;
use Livewire\WithPagination;

class ListPartnerReports extends Component
{
    use WithPagination;

    public ?string $search;

    public function render()
    {
        $partners = Partner::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (EloquentBuilder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.financial-reports.list-partner-reports', compact('partners'));
    }
}
