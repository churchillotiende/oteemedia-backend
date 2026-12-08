<?php

namespace App\Livewire\Employees\Leave;

use App\Models\LeaveApprovers;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListLeaveApprovers extends Component
{
    use WithPagination;

    #[Url]
    public $search;

    public function render()
    {
        $users = LeaveApprovers::query()
            ->select('id', 'approver_id', 'approver_name', 'employee_name', 'approval_level', 'final_approver', 'request', 'emp_id', \DB::raw('COUNT(*) AS count'), \DB::raw('MAX(id) AS max_id'))
            ->orderByDesc('max_id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->groupBy('id', 'approver_id', 'approver_name', 'approval_level', 'final_approver', 'request', 'emp_id', 'employee_name')
            ->paginate(10);

        return view('livewire.employees.leave.list-leave-approvers', compact('users'));
    }

    public function delete($id)
    {
        try {
            LeaveApprovers::where('id', $id)->delete();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('leave.approvers'))->with('message.success', 'Record Deleted Successfully');
    }
}
