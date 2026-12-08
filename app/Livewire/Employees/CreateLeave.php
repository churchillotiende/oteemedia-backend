<?php

namespace App\Livewire\Employees;

use App\Models\Leave;
use DB;
use Livewire\Component;

class CreateLeave extends Component
{
    public $employee;

    public $leave_type;

    public $validate_from;

    public $validate_to;

    public $leave_reason;

    public $employee_id;

    public function rules(): array
    {
        return [
            'leave_type' => 'required|string',
            'leave_reason' => 'required',
        ];
    }

    public function render()
    {
        $employees = DB::table('employees')->get();

        return view('livewire.employees.create-leave', compact('employees'));
    }

    public function store()
    {
        $this->validate();

        $this->employee_id = auth()->user()->id;

        Leave::create([
            'employee' => $this->employee,
            'leave_type' => $this->leave_type,
            'validate_from' => $this->validate_from,
            'validate_to' => $this->validate_to,
            'leave_reason' => $this->leave_reason,
            'employee_id' => $this->employee_id,
        ]);

        return redirect(route('admin.leaves'))->with('message.success', 'Leave Created Successfully');

    }
}
