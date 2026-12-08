<?php

namespace App\Livewire\Payroll;

use App\Models\Payroll\SalaryPayslip;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListEmployeePayslips extends Component
{
    use WithPagination;

    public function render()
    {
        $records = SalaryPayslip::query()
            ->with('employee', 'payroll')
            ->when((! Auth::user()->hasPermissionTo('payslips.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('payslips.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's payslips, and they are not an employee
                $q->where('id', -1);
            })
            ->paginate(10);

        return view('livewire.payroll.list-employee-payslips', compact('records'));
    }
}
