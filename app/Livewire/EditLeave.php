<?php

namespace App\Livewire;

use App\Models\Leave;
use App\Models\LeaveApproval;
use App\Models\User;
use DB;
use Livewire\Component;

class EditLeave extends Component
{
    public $employee;

    public $leave_type;

    public $validate_from;

    public $validate_to;

    public $leave_reason;

    public $leave;

    public $status;

    public array $user_leave_permissions = [];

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
        $leave = $this->leave;
        $employees = DB::table('employees')->get();

        return view('livewire.edit-leave', compact('employees', 'leave'));
    }

    // public function update()
    // {
    //     $this->leave->update([
    //         'employee' => $this->employee,
    //         'leave_type' => $this->leave_type,
    //         'validate_from' => $this->validate_from,
    //         'validate_to' => $this->validate_to,
    //         'leave_reason' => $this->leave_reason,
    //         'status' => $this->status,
    //     ]);

    //     $this->updateUserSectionPermissions();

    //     return redirect(route('admin-leaves'))->with('message.success', 'Leave Updated Successully');
    // }

    public function populate_user_leave_permissions(): void
    {
        $users = User::query()
            ->select('id', 'name')
            ->get();

        foreach ($users as $user) {
            $leave_permissions = [
                'uuid' => strval(\Str::uuid()),
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                ],
                'leave_permissions' => [
                    'can_approve' => $user->hasPermissionTo('leave.approve'),
                    'can_reject' => $user->hasPermissionTo('leave.reject'),
                    // Add other leave-related permissions as needed
                ],
            ];

            $this->user_leave_permissions[] = $leave_permissions;
        }
    }

    public function approveLeave($id)
    {
        // $this->validate();

        LeaveApproval::create([
            'leave_id' => $this->leave->id,
            'approved_by' => auth()->user()->id,
        ]);

        return redirect()->route('admin.leaves')->with('message.success', 'Leave has been approved  successfully!');
    }
}
