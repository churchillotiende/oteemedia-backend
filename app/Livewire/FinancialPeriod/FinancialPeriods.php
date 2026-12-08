<?php

namespace App\Livewire\FinancialPeriod;

use App\Models\FinancialPeriod;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class FinancialPeriods extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $financialPeriod = FinancialPeriod::findOrFail($this->deleteId);
        $financialPeriod->delete();

        return redirect()->route('financial-periods.index')->with('message.success', 'Financial Period has beeen deleted.');
    }

    public function render()
    {
        $financialPeriods = FinancialPeriod::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.financial-period.financial-periods', compact('financialPeriods'));
    }
}
