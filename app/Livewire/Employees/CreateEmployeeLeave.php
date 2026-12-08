<?php

namespace App\Livewire\Employees;

use App\Models\Leave;
use App\Models\User;
use Livewire\Component;

class CreateEmployeeLeave extends Component
{
    public $employee_id;

    public $leave_type;

    public $validate_from;

    public $validate_to;

    public $leave_reason;

    public function rules(): array
    {
        return [
            'employee_id' => 'required|numeric',
            'leave_type' => 'required|string',
            'validate_from' => 'required|string',
            'validate_to' => 'required|string',
            'leave_reason' => 'required|string',
        ];
    }

    public function render()
    {
        return view('livewire.employees.create-employee-leave');
    }

    public function store()
    {
        // $this->validate();
        $this->employee_id = auth()->user()->id;
        $employee_name = User::findOrFail($this->employee_id)->name;
        $new_leave = Leave::create([
            'employee' => $employee_name,
            'leave_type' => $this->leave_type,
            'validate_from' => $this->validate_from,
            'validate_to' => $this->validate_to,
            'leave_reason' => $this->leave_reason,
            'employee_id' => $this->employee_id,
        ]);

        return redirect(route('employee.leaves'))->with('message.success', 'Leave Created Successfully');

    }
}
