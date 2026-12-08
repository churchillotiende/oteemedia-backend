<?php

namespace App\Livewire\Payroll;

use App\Models\Payroll\SalaryPayroll;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListSalaryPayrolls extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public function render()
    {
        $records = SalaryPayroll::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('batch_name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.payroll.list-salary-payrolls', compact('records'));
    }
}
