<?php

namespace App\Livewire\Knowledgebase\Appraisals;

use App\Models\Knowledgebase\Appraisal;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListEmployeeAppraisals extends Component
{
    use WithPagination;

    public function mount() {}

    public function render()
    {
        $records = Appraisal::query()
            ->with(['employee:id,name'])
            ->when((! Auth::user()->hasPermissionTo('appraisal_employee.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('appraisal_employee.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's appraisal_employee, and they are not an employee
                $q->where('id', -1);
            })
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.knowledgebase.appraisals.list-employee-appraisals', compact('records'));
    }
}
