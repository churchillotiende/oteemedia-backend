<?php

namespace App\Livewire\Employees\SalaryAdvance;

use App\Models\Employee;
use App\Models\LeaveApprovers;
use App\Models\Models\SalaryAdvance\AdvanceFirstLevelApproval as Advance;
use App\Models\User;
use Auth;
use Livewire\Component;

class FinalLevelApproval extends Component
{
    public function render()
    {
        // Initialize as an empty query
        $advancesQuery = collect();

        if (Auth::user()->hasPermissionTo(' advance_final_level_approvals.view')) {
            // If the user has permission, retrieve all salary advances
            $advancesQuery = Advance::query()->orderByDesc('id'); // Adjust the number as needed
        } else {
            $employee = auth()->user()->employee;

            // Retrieve salary advances for employees this user is an approver for
            $approvers = LeaveApprovers::where('approver_id', $employee->id)
                ->where('final_approver', 'YES')
                ->where('request', 'Salary Advance')
                ->get();

            if ($approvers->isNotEmpty()) {
                // Collect all employee IDs
                $employeeIds = $approvers->pluck('employee_id')->toArray();

                // Fetch the salary advances for these employee IDs
                $approverAdvancesQuery = Advance::whereIn('employee_id', $employeeIds);

                // Merge the approver advances with the existing advances query
                $advancesQuery->whereIn('id', $approverAdvancesQuery->pluck('id'));
            } else {
                // If no approvers, filter based on employee
                $advancesQuery->where('employee_id', $employee->id);
            }
        }

        // Paginate the filtered advances
        $advances = $advancesQuery->paginate(10); // Adjust the number as needed

        return view('livewire.employees.salary-advance.final-level-approval', ['advances' => $advances]);
    }
}
