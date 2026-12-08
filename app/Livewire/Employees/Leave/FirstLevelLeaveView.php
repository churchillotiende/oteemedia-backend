<?php

namespace App\Livewire\Employees\Leave;

use App\Mail\FirstLeaveApproval;
use App\Mail\FirstLevelLeaveRejection;
use App\Models\Employee;
use App\Models\FirstLevelApproval;
use App\Models\Leave;
use App\Models\LeavePeriod;
use App\Models\LeaveType;
use App\Notifications\FirstLevelLeaveApproval;
use App\Notifications\FirstLevelLeaveRejection as FirstLevelLeaveRejectionNotification;
use Livewire\Component;
use Mail;
use Notification;

class FirstLevelLeaveView extends Component
{
    public $employee_id;

    public $name;

    public $delegated_to;

    public $leave_type;

    public $applicants_comment;

    public $approver_comment;

    public $start_date;

    public $end_date;

    public $no_of_days;

    public $first_level_approval;

    public $leave_request;

    public $employee;

    public $users;

    public $leave_periods;

    public $leave_types;

    public function mount($id)
    {
        $this->first_level_approval = FirstLevelApproval::query()->findOrFail($id);

        $this->leave_request = Leave::find($this->first_level_approval->leave_id);

        $employee = Employee::query()
            ->where('id', $this->first_level_approval->employee_id)
            ->first();

        $this->employee_id = $employee->emp_id;
        $this->name = $this->first_level_approval->employee;
        $this->leave_type = $this->first_level_approval->leave_type;
        $this->applicants_comment = $this->first_level_approval->leave_reason;
        $this->start_date = $this->first_level_approval->start_date;
        $this->end_date = $this->first_level_approval->end_date;
        $this->no_of_days = $this->first_level_approval->no_of_days;
        $this->delegated_to = $this->first_level_approval->delegated_to;
        $this->users = Employee::query()->get();

        $this->leave_periods = LeavePeriod::query()->get();

        $this->leave_types = LeaveType::query()->get();
    }

    public function render()
    {
        return view('livewire.employees.leave.first-level-leave-view');
    }

    public function approveLeave()
    {
        $this->first_level_approval->status = 'Forwaded';
        $this->first_level_approval->approver_comment = $this->approver_comment;
        $this->first_level_approval->save();

        $this->employee = Employee::query()
            ->where('id', $this->first_level_approval->employee_id)
            ->first();

        Mail::to($this->employee->email)->send(new FirstLeaveApproval($this->first_level_approval));

        Mail::to(auth()->user()->email)->send(new FirstLeaveApproval($this->first_level_approval));

        Mail::to('fassil@africanbiodiversity.org')->send(new FirstLeaveApproval($this->first_level_approval));

        Notification::send([$this->employee, auth()->user()], new FirstLevelLeaveApproval($this->first_level_approval));

        return redirect(route('leave.first-approval'))->with('message.success', 'Leave Approved Successfully');
    }

    public function declineLeave()
    {
        $this->first_level_approval->status = 'Rejected';
        $this->first_level_approval->save();
        $this->leave_request->status = 'Declined';
        $this->leave_request->approver_comment = $this->approver_comment;
        $this->leave_request->save();
        $this->employee = Employee::query()
            ->where('id', $this->first_level_approval->employee_id)
            ->first();
        Mail::to(auth()->user()->email)->send(new FirstLevelLeaveRejection($this->first_level_approval));
        Mail::to($this->employee->email)->send(new FirstLevelLeaveRejection($this->first_level_approval));
        Mail::to('fassil@africanbiodiversity.org')->send(new FirstLeaveApproval($this->first_level_approval));

        Notification::send([$this->employee, auth()->user()], new FirstLevelLeaveRejectionNotification($this->first_level_approval));

        return redirect(route('leave.first-approval'))->with('message.success', 'Leave Declined Successfully');
    }
}
