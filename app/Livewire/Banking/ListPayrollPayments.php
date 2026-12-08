<?php

namespace App\Livewire\Banking;

use App\Models\Payroll\SalaryPayroll;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ListPayrollPayments extends Component
{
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

        return view('livewire.banking.list-payroll-payments', compact('records'));
    }
}
