<?php

namespace App\Livewire\Employees\Leave;

use App\Models\LeavePeriod;
use App\Models\LeaveType as TypeModel;
use Illuminate\Support\Collection;
use Livewire\Component;

class EditLeaveType extends Component
{
    public $name_of_leave_type;

    public $code;

    public $maximum_carry_over;

    public $maximum_consecutive_days_taken;

    public $days_earned_per_month;

    public $notes;

    public ?bool $treat_holidays_as_leaves = null;

    public ?bool $allow_multiple_entitlements_for_the_same_period = null;

    public $before_start_date;

    public ?int $leave_period_id;

    public $leave_type;

    public Collection $leave_periods;

    public function mount(?int $id = null)
    {
        $this->leave_periods = LeavePeriod::query()
            ->where('leave_period_status', 'Open')
            ->get();
        $this->leave_type = $id ? TypeModel::query()
            ->findOrFail($id) : new TypeModel;
        $this->name_of_leave_type = $this->leave_type->name_of_leave_type;
        $this->maximum_carry_over = $this->leave_type->maximum_carry_over;
        $this->maximum_consecutive_days_taken = $this->leave_type->maximum_consecutive_days_taken;
        $this->leave_period_id = $this->leave_type->leave_period_id ?? -1;
        $this->treat_holidays_as_leaves = $this->leave_type->treat_holidays_as_leaves !== null ? (bool) $this->leave_type->treat_holidays_as_leaves : null;
        $this->allow_multiple_entitlements_for_the_same_period = $this->leave_type->allow_multiple_entitlements_for_the_same_period !== null ? (bool) $this->leave_type->allow_multiple_entitlements_for_the_same_period : null;
    }

    public function rules(): array
    {
        return [
            'name_of_leave_type' => 'string|required',
            'maximum_carry_over' => 'numeric|nullable',
            'maximum_consecutive_days_taken' => 'numeric|nullable',
            'leave_period_id' => 'required|integer',
        ];
    }

    public function render()
    {
        return view('livewire.employees.leave.edit-leave-type');
    }

    public function store()
    {
        $this->validate();

        try {
            \DB::beginTransaction();

            $this->leave_type->name_of_leave_type = $this->name_of_leave_type;
            $this->leave_type->maximum_carry_over = $this->maximum_carry_over;
            $this->leave_type->maximum_consecutive_days_taken = $this->maximum_consecutive_days_taken;
            $this->leave_type->treat_holidays_as_leaves = $this->treat_holidays_as_leaves ? $this->leave_type->treat_holidays_as_leaves ?? now() : null;
            $this->leave_type->allow_multiple_entitlements_for_the_same_period = $this->allow_multiple_entitlements_for_the_same_period ? $this->leave_type->allow_multiple_entitlements_for_the_same_period ?? now() : null;
            $this->leave_type->before_start_date = $this->before_start_date;
            $this->leave_type->leave_period_id = $this->leave_period_id ? $this->leave_period_id : null;
            $this->leave_type->notes = $this->notes;

            $this->leave_type->save();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            throw $e;
        }

        return redirect()->route('leave.types.view')->with('message.success', 'Record updated successfully');
    }
}
