<?php

namespace App\Livewire\Knowledgebase\Appraisals;

use App\Models\Knowledgebase\Appraisal;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListSupervisorAppraisals extends Component
{
    use WithPagination;

    public function render()
    {
        $records = Appraisal::query()
            ->with(['employee:id,name'])
            ->when((! Auth::user()->hasPermissionTo('appraisal_supervisor.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('supervisor_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('appraisal_supervisor.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's appraisal_supervisor.view they are not an employee
                $q->where('id', -1);
            })
            ->when(Auth::user()->hasPermissionTo('appraisal_supervisor.view') && ! Auth::user()->hasRole('super-admin'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->whereHas('employee.jobDetail', function (Builder $query) use ($user) {
                    $query->where('supervisor_id', $user->employee?->id);
                });
            })
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.knowledgebase.appraisals.list-supervisor-appraisals', compact('records'));
    }
}
