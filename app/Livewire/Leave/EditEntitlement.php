<?php

namespace App\Livewire\Leave;

use App\Models\Employee;
use App\Models\Entitlement as EntitlementModel;
use App\Models\LeavePeriod;
use App\Models\LeaveType;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class EditEntitlement extends Component
{
    use WithPagination;

    public $employee_id = -1;

    public $name = -1;

    public $maximum_consecutive_days_taken;

    public $leave_period = -1;

    public $days_allocated;

    public $carry_over_expiry_date;

    public ?bool $previous_leave_balance = null;

    public $previous_leave_days;

    public $selected_leave_type;

    public $leave_types;

    public $period;

    public $user;

    public $selectAll = false;

    public $users_data = [];

    public $selectedEmployees = [];

    public $employee;

    public $emp_id;

    public $leave_periods;

    public $entitlement;

    public function rules(): array
    {
        return [
            'employee_id' => 'required',
            'leave_period' => 'required',
            'selected_leave_type' => 'required',
        ];
    }

    public function mount(?int $id = null): void
    {
        $this->entitlement = EntitlementModel::query()
            ->findOrFail($id);

        $this->emp_id = $this->entitlement->emp_id;
        $this->previous_leave_balance = (bool) $this->entitlement->previous_leave_balance;
        // $this->previous_leave_days = $this->entitlement?->previous_leave_days;
        $this->employee_id = $this->entitlement->employee_id;
        $this->leave_period = $this->entitlement->leave_period_id ?? -1;
        $this->maximum_consecutive_days_taken = $this->entitlement->maximum_consecutive_days_taken;
        $this->days_allocated = $this->entitlement->days_allocated;
        $this->carry_over_expiry_date = $this->entitlement->carry_over_expiry_date;
        $this->selected_leave_type = $this->entitlement->leave_type;

        // Load leave periods
        $this->leave_periods = LeavePeriod::where('leave_period_status', 'Open')->get();

        // Load leave types if a leave period is set
        if ($this->leave_period !== -1) {
            $this->loadLeaveTypes();
        }
    }

    public function render()
    {
        $users = Employee::query()
            ->whereNull('deactivated_at')
            ->get();
        $loggedInEmployeeId = auth()->user()->id;

        $leave_types = LeaveType::all();

        // $leave_periods = LeavePeriod::where('leave_period_status', 'Open')
        //     ->get();

        return view('livewire.leave.edit-entitlement', compact('users'));
    }

    public function loadLeaveTypes()
    {
        $this->period = LeavePeriod::find($this->leave_period);
        if ($this->period) {
            $this->leave_types = $this->period->leaveTypes()->pluck('name_of_leave_type')->toArray();
        } else {
            $this->leave_types = [];
        }
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'employee_id') {
            $this->user = Employee::where('id', $this->employee_id)->first();

            if ($this->user) {
                $this->name = $this->user->name;
            } else {
                $this->name = null;
            }
        }

        if ($propertyName === 'name' && $this->name) {
            $this->user = Employee::where('name', $this->name)->first();

            if ($this->user) {
                $this->employee_id = $this->user->id;
            } else {
                $this->employee_id = null;
            }
        }

        if ($propertyName === 'leave_period') {
            $this->loadLeaveTypes();
        }

        if ($propertyName === 'selected_leave_type' && $this->selected_leave_type !== -1) {
            $this->selected_leave_type = $this->selected_leave_type;
        }

        if ($propertyName === 'previous_leave_balance' && $this->previous_leave_balance !== null) {
            if (! empty($this->user->leaves)) {
                foreach ($this->user->leaves as $user_leave) {
                    if ($user_leave->leave_type == $this->selected_leave_type) {
                        $days_requested = $user_leave->no_of_days;

                        $startDate = Carbon::parse($this->period->leave_period_start_date);
                        $endDate = Carbon::parse($this->period->leave_period_end_date);

                        // Calculate the difference in days
                        $allocated_days = $startDate->diff($endDate)->days;
                        $this->previous_leave_days = ($allocated_days - $days_requested);
                    }
                }
            }
        }

        if ($propertyName === 'carry_over_expiry_date') {
            // Check if carry over expiry date is greater than today's date
            $carryOverExpiryDate = Carbon::parse($this->carry_over_expiry_date);
            if ($carryOverExpiryDate->isAfter(now())) {
                // Reset previous leave balance if carry over expiry date is in the future
                $this->previous_leave_balance = null;
            }
        }
    }

    public function store()
    {
        $this->validate();
        try {
            $this->period = LeavePeriod::where('id', $this->leave_period)->first();
            $leaveTypes = $this->period->leaveTypes()->pluck('name_of_leave_type')->toArray();
            $this->leave_types = $leaveTypes;
            $startDate = Carbon::parse($this->period->leave_period_start_date);
            $endDate = Carbon::parse($this->period->leave_period_end_date);

            // Calculate the difference in days
            $allocated_days = $startDate->diff($endDate)->days;
            $this->previous_leave_balance ? $allocated_days = $startDate->diff($endDate)->days + $this->previous_leave_days : $allocated_days = $startDate->diff($endDate)->days;

            $employee = Employee::query()
                ->where('emp_id', $this->emp_id)
                ->first();

            $employee_id = $employee->id;

            $this->entitlement->employee_id = $employee_id;
            $this->entitlement->emp_id = $this->emp_id;
            $this->entitlement->maximum_consecutive_days_taken = $this->maximum_consecutive_days_taken;
            $this->entitlement->leave_period_id = $this->leave_period;
            $this->entitlement->days_allocated = $allocated_days;
            $this->entitlement->carry_over_expiry_date = $this->carry_over_expiry_date;
            $this->entitlement->previous_leave_balance = $this->previous_leave_balance ? $this->entitlement->previous_leave_balance ?? now() : null;
            $this->entitlement->leave_type = $this->selected_leave_type;
            $this->entitlement->save();

            // Mark the selected leave period as used
            if ($this->leave_period !== -1) {
                EntitlementModel::where('leave_period_id', $this->leave_period)->update(['used' => true]);
            }

            \DB::commit();
        } catch (\Throwable $th) {
            \DB::rollBack();
            throw $th;
        }

        return redirect(route('leave.entitlements.view'))->with('message.success', 'Leave Entitlement Saved Successfully');
    }
}
