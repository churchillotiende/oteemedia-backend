<?php

namespace App\Livewire\Employees\Leave;

use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveApprovers;
use App\Models\User;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListRequests extends Component
{
    public $user;

    use WithPagination;

    public $deleteId;

    public function render()
    {
        $leavesQuery = Leave::query()
            ->orderByDesc('id')
            ->when((! Auth::user()->hasPermissionTo('leaves.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('leaves.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's leave requests, and they are not an employee
                $q->where('id', -1);
            });

        // Retrieve leaves for employees this user is an approver for
        $approvers = LeaveApprovers::where('approver_id', auth()->user()->employee?->id)->get();

        if ($approvers->isNotEmpty()) {
            // Collect all employee IDs
            $employeeIds = $approvers->pluck('employee_id')->toArray();

            // Fetch the leave requests for these employee IDs
            $approverLeaves = Leave::query()
                ->whereIn('employee_id', $employeeIds);

            // Merge the approver leaves with the existing leaves query
            $leavesQuery->orWhereIn('id', $approverLeaves->pluck('id'));
        }

        // Paginate the leaves
        $leaves = $leavesQuery->paginate(10); // Adjust the number as needed

        return view('livewire.employees.leave.list-requests', ['leaves' => $leaves]);
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        try {
            $leave = Leave::find($this->deleteId);
            $leave->delete();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('leave.requests.view'))->with('message.success', 'Record Deleted Successfully');
    }
}
