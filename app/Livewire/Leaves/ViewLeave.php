<?php

namespace App\Livewire\Leaves;

use App\Models\Leave;
use DB;
use Livewire\Component;

class ViewLeave extends Component
{
    public $employee;

    public $leave_type;

    public $validate_from;

    public $validate_to;

    public $leave_reason;

    public $leave;

    public $status;

    public function mount(int $id)
    {
        $this->leave = Leave::findOrFail($id);
        $this->employee = $this->leave->employee;
        $this->leave_type = $this->leave->leave_type;
        // $this->validate_from = $this->leave->validate_from;
        // $this->validate_to = $this->leave->validate_to;
        // $this->leave_reason = $this->leave->leave_reason;
        $this->status = $this->leave->status;

    }

    public function render()
    {
        $employees = DB::table('employees')->get();

        return view('livewire.edit-leave', compact('employees'));
    }

    public function update()
    {
        $this->leave->update([
            'employee' => $this->employee,
            'leave_type' => $this->leave_type,
            'validate_from' => $this->validate_from,
            'validate_to' => $this->validate_to,
            'leave_reason' => $this->leave_reason,
            'status' => $this->status,
        ]);

        return redirect(route('admin-leaves'))->with('message.success', 'Leave Updated Successully');
    }
}
