<?php

namespace App\Livewire;

use App\Models\Employee;
use App\Models\Leave;
use DB;
use Livewire\Component;

class EmployeeLeave extends Component
{
    public function mount() {}

    public function render()
    {
        $employee_id = auth()->user()->id;
        $employee_name = Employee::findOrFail($employee_id)->name;

        $leaves = DB::table('leaves')
            ->where('employee', $employee_name)
            ->get();

        return view('livewire.employee-leave', compact('leaves'));
    }

    public function delete($leave_id)
    {
        $leave_to_be_deleted = Leave::where('id', $leave_id);
        $leave_to_be_deleted->delete();

        return redirect(route('employee.leaves'))->with('message.success', 'Leave Deleted Successfully');
    }
}
