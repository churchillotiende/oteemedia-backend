<?php

namespace App\Livewire\Employees\Leave;

use App\Models\Employee;
use App\Models\FirstLevelApproval as Leave;
use App\Models\LeaveApprovers;
use App\Models\User;
use Auth;
use Livewire\Component;
use Livewire\WithPagination;

class FinalLevelApproval extends Component
{
    use WithPagination;

    public function render()
    {
        $leavesQuery = collect();

        if (Auth::user()->hasPermissionTo('final_level_approvals.view')) {
            $leavesQuery = Leave::query()->orderByDesc('id');
        } else {
            // Retrieve the employee's leave requests
            $employee = auth()->user()->employee;

            // Retrieve leaves for employees this user is an approver for
            $approvers = LeaveApprovers::query()
                ->where('final_approver', 'YES')
                ->where('request', 'Leave')
                ->where('approver_id', $employee->id)
                ->get();

            if ($approvers->count() > 0) {
                // Collect all employee IDs
                $employeeIds = $approvers->pluck('employee_id')->toArray();

                // Fetch the leave requests for these employee IDs
                $approverLeavesQuery = Leave::query()
                    ->whereIn('employee_id', $employeeIds);

                // Merge the approver leaves with the existing leaves query
                $leavesQuery->whereIn('id', $approverLeavesQuery->pluck('id'))
                    ->whereNotIn('status', ['Rejected', 'created']);
            } else {
                // If there are no approvers, filter leaves based on the employee
                $leavesQuery->where('employee_id', $employee->id)
                    ->whereNotIn('status', ['Rejected', 'created']);
            }

        }

        // Paginate the filtered leaves
        $leaves = $leavesQuery->paginate(10); // Adjust the number as needed

        return view('livewire.employees.leave.final-level-approval', ['leaves' => $leaves]);
    }
}
