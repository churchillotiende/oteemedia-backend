<?php

namespace App\Livewire\Employees;

use App\Models\Employee;
use App\Models\Leave;
use DB;
use Livewire\Component;

class EmployeeLeave extends Component
{
    public function render()
    {
        // $employee_id = auth()->user()->id ?? null;

        // $employee = Employee::findOrFail($employee_id);
        // $employee_name = $employee->name;

        $leaves = DB::table('leaves')
        // ->where('employee', 'like', '%' . $employee_name . '%')
            ->get();

        return view('livewire.employees.employee-leave', compact('leaves'));
    }

    public function delete($leave_id)
    {
        $leave_to_be_deleted = Leave::where('id', $leave_id);
        $leave_to_be_deleted->delete();

        return redirect(route('employee.leaves'))->with('message.success', 'Leave Deleted Successfully');
    }
}
