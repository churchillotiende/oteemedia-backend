<?php

namespace App\Livewire\Settings\Leave;

use App\Models\LeavePeriod;
use App\Models\LeaveType as TypeModel;
use Livewire\Component;

class LeaveType extends Component
{
    public $name_of_leave_type;

    public $code;

    public $maximum_carry_over;

    public $maximum_consecutive_days_taken;

    public $days_earned_per_month;

    public $notes;

    public $treat_holidays_as_leaves = null;

    public $allow_multiple_entitlements_for_the_same_period = null;

    public $before_start_date;

    public $maximum_days_borrowed;

    public $leave_period_id = -1;

    public function rules(): array
    {
        return [
            'name_of_leave_type' => 'string|required',
            'code' => 'string|nullable',
            'maximum_consecutive_days_taken' => 'numeric|nullable',
            'days_earned_per_month' => 'numeric|nullable',
            'notes' => 'string|nullable',
            'maximum_days_borrowed' => 'numeric|nullable',
            'leave_period_id' => 'required|integer',
        ];
    }

    public function render()
    {
        $leave_periods = LeavePeriod::query()
            ->where('leave_period_status', 'Open')
            ->get();

        return view('livewire.settings.leave.leave-type', compact('leave_periods'));
    }

    public function store()
    {
        $this->validate();
        $leave = TypeModel::create([
            'name_of_leave_type' => $this->name_of_leave_type,
            'code' => $this->code,
            'maximum_carry_over' => $this->maximum_carry_over,
            'maximum_consecutive_days_taken' => $this->maximum_consecutive_days_taken,
            'days_earned_per_month' => $this->days_earned_per_month,
            'maximum_days_borrowed' => $this->maximum_days_borrowed,
            'treat_holidays_as_leaves' => $this->treat_holidays_as_leaves ? $this->leave->treat_holidays_as_leaves ?? now() : null,
            'allow_multiple_entitlements_for_the_same_period' => $this->allow_multiple_entitlements_for_the_same_period ? $this->leave->allow_multiple_entitlements_for_the_same_period ?? now() : null,
            'before_start_date' => $this->before_start_date,
            'notes' => $this->notes,
            'leave_period_id' => $this->leave_period_id,
        ]);

        return redirect()->route('leave.types.view')->with('message.success', 'Record saved successfully');
    }
}
