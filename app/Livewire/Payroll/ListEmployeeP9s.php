<?php

namespace App\Livewire\Payroll;

use App\Models\Employee;
use App\Models\Payroll\SalaryPayslip;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;

class ListEmployeeP9s extends Component
{
    public ?Employee $employee;

    #[Url]
    public ?int $year;

    public function mount(Employee $employee)
    {
        $this->year = (int) now()->format('Y');
        $this->employee = $employee;
    }

    public function render()
    {
        $records = SalaryPayslip::query()
            ->with('payroll')
            ->where('employee_id', $this->employee->id)
            ->whereHas('payroll', function (Builder $q) {
                $q->where('year', $this->year);
            })
            ->orderBy('id')
            ->get();

        return view('livewire.payroll.list-employee-p9s', compact('records'));
    }
}
