<?php

namespace App\Livewire\Employees\Leave;

use App\Models\Employee;
use App\Models\FirstLevelApproval as Leave;
use App\Models\FirstLevelApproval as ModelsFirstLevelApproval;
use App\Models\LeaveApprovers;
use App\Models\User;
use Auth;
use Livewire\Component;
use Livewire\WithPagination;

class FirstLevelApproval extends Component
{
    public $user;

    public $deleteId;

    use WithPagination;

    public function render()
    {
        $leavesQuery = collect();

        // Logged in user has permission to view leaves

        if (Auth::user()->hasPermissionTo('first_level_approvals.view')) {
            // If the user is a super admin, retrieve all leave requests
            // No need for additional query modification here, just paginate
            $leavesQuery = Leave::query()->orderByDesc('id'); // Adjust the number as needed
        } else {
            // Retrieve the employee's leave requests
            $employee = auth()->user()->employee;

            // if ($employee) {
            //     $leavesQuery = Leave::where('employee_id', $employee->id)
            //         ->whereNotIn('status', ['Rejected', 'created']);
            // }

            // Retrieve leaves for employees this user is an approver for
            $approvers = LeaveApprovers::query()
                ->where('final_approver', 'NO')
                ->where('request', 'Leave')
                ->where('approver_id', $employee->id)
                ->get();

            if ($approvers->count() > 0) {
                // Collect all employee IDs
                $employeeIds = $approvers->pluck('employee_id')->toArray();

                // Fetch the leave requests for these employee IDs
                $approverLeaves = Leave::whereIn('employee_id', $employeeIds);

                // Merge the approver leaves with the existing leaves query
                $leavesQuery->whereIn('id', $approverLeaves->pluck('id'))
                    ->whereNotIn('status', ['Rejected', 'created']);
            } else {
                // If there are no approvers, filter leaves based on the employee
                $leavesQuery->where('employee_id', $employee->id)
                    ->whereNotIn('status', ['Rejected', 'created']);
            }
        }

        // Paginate the filtered leaves
        $leaves = $leavesQuery->paginate(10); // Adjust the number as needed

        return view('livewire.employees.leave.first-level-approval', ['leaves' => $leaves]);
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        try {
            $leave = ModelsFirstLevelApproval::find($this->deleteId);
            $leave->delete();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('leave.first-approval'))->with('message.success', 'Record Deleted Successfully');
    }
}
