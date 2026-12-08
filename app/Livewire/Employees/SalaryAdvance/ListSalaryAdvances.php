<?php

namespace App\Livewire\Employees\SalaryAdvance;

use App\Models\Employee;
use App\Models\LeaveApprovers;
use App\Models\SalaryAdvance;
use App\Models\User;
use Auth;
use DB;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ListSalaryAdvances extends Component
{
    public $deleteId;

    public $user;

    public function render()
    {
        // Initialize as an empty query
        $advancesQuery = SalaryAdvance::query()
            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view others' salary advances, and they are not an employee
                $q->where('id', -1);
            });

        // Retrieve salary advances for employees this user is an approver for
        $approvers = LeaveApprovers::where('approver_id', auth()->user()->employee?->id)->get();

        if ($approvers->isNotEmpty()) {
            // Collect all employee IDs
            $employeeIds = $approvers->pluck('employee_id')->toArray();

            // Fetch the salary advances for these employee IDs
            $approverAdvancesQuery = SalaryAdvance::whereIn('employee_id', $employeeIds);

            // Merge the approver advances with the existing advances query
            $advancesQuery->orWhereIn('id', $approverAdvancesQuery->pluck('id'));
        }

        // Paginate the advances
        $advances = $advancesQuery->paginate(10); // Adjust the number as needed

        return view('livewire.employees.salary-advance.list-salary-advances', ['advances' => $advances]);
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        try {
            SalaryAdvance::query()
                ->findOrFail($this->deleteId)
                ->delete();
            \DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()->route('salary-advances.list')->with('message.success', 'Record deleted successfully');
    }
}
