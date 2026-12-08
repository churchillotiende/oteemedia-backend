<?php

namespace App\Livewire\Settings\Leave;

use App\Models\Employee;
use App\Models\Entitlement as EntitlementModel;
use App\Models\LeavePeriod;
use App\Models\LeaveType;
use Carbon\Carbon;
use DB;
use Livewire\Component;
use Livewire\WithPagination;

class Entitlement extends Component
{
    use WithPagination;

    public $employee_id = -1;

    public $name = -1;

    public $maximum_consecutive_days_taken;

    public $leave_period_id = -1;

    public $days_allocated;

    public $carry_over_expiry_date;

    public ?bool $previous_leave_balance = null;

    public $previous_leave_days;

    public $selected_leave_type = -1;

    public $leave_types;

    public $period;

    public $user;

    public $selectAll = false;

    public $users_data = [];

    public $selectedEmployees = [];

    public $employee;

    public function rules(): array
    {
        return [
            'employee_id' => 'required',
            'leave_period_id' => 'required',
            'selected_leave_type' => 'required',
        ];
    }

    public function toggleSelectAll()
    {
        $this->selectedEmployees = $this->selectAll
            ? array_fill_keys($this->getEmployeeIds(), true)
            : [];
    }

    private function getEmployeeIds()
    {
        $users = Employee::query()
            ->get();

        return collect($users)->pluck('id')->toArray();
    }

    public function toggleSelectedEmployees()
    {
        $this->selectAll = false;
    }

    public function render()
    {
        $users = Employee::query()
            ->whereNull('deactivated_at')
            ->paginate(10);
        $loggedInEmployeeId = auth()->user()->id;

        $leave_types = LeaveType::all();

        // Initialize leave periods to an empty array
        // $leave_periods = [];

        // // Check if a leave type is selected
        // if ($this->leave_type != -1) {
        //     // Find the selected leave type
        //     $selected_leave_type = $leave_types->firstWhere('name_of_leave_type', $this->leave_type);

        //     // If the leave type allows multiple entitlements for the same period
        //     if ($selected_leave_type && $selected_leave_type->allow_multiple_entitlements_for_the_same_period) {
        //         // Retrieve all open leave periods
        //         $leave_periods = LeavePeriod::where('leave_period_status', 'Open')->get();
        //     } else {
        //         // Retrieve leave periods that are not associated with the logged-in employee
        //         // $leave_periods = LeavePeriod::where('leave_period_status', 'Open')
        //         //     ->whereDoesntHave('entitlements', function ($query) use ($loggedInEmployeeId) {
        //         //         $query->where('employee_id', $loggedInEmployeeId);
        //         //     })
        //         //     ->get();

        //         $leave_periods = LeavePeriod::where('leave_period_status', 'Open')
        //             ->whereDoesntExist(function ($query) use ($loggedInEmployeeId) {
        //                 $query->from('entitlements')
        //                     ->whereColumn('entitlements.leave_period', 'leave_periods.leave_period_name')
        //                     ->where('employee_id', $loggedInEmployeeId);
        //             })
        //             ->get();

        //     }
        // }

        $leave_periods = LeavePeriod::where('leave_period_status', 'Open')
            ->get();

        return view('livewire.settings.leave.entitlement', compact('users', 'leave_periods'));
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

        if ($propertyName === 'leave_period_id' && $this->leave_period_id) {
            $this->period = LeavePeriod::query()
                ->where('id', $this->leave_period_id)->first();

            if ($this->period) {
                // Assuming you have defined the relationship correctly in the LeavePeriod model
                $leaveTypes = $this->period->leaveTypes()->pluck('name_of_leave_type')->toArray();
                $this->leave_types = $leaveTypes;
            } else {
                $this->leave_types = null;
            }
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
                        $allocated_days = $user_leave->maximum_consecutive_days_taken;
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
        $startDate = Carbon::parse($this->period->leave_period_start_date);
        $endDate = Carbon::parse($this->period->leave_period_end_date);

        // Calculate the difference in days
        // $allocated_days = $startDate->diff($endDate)->days;

        $this->previous_leave_balance ? $allocated_days = $startDate->diff($endDate)->days + $this->previous_leave_days : $allocated_days = $startDate->diff($endDate)->days;

        foreach ($this->selectedEmployees as $employeeId => $isChecked) {
            if ($isChecked) {

                $this->employee = Employee::query()
                    ->where('id', $employeeId)
                    ->whereNull('deactivated_at')
                    ->get();

                foreach ($this->employee as $user) {

                    $employee_id = $user->id;
                    $employee_name = $user->name;

                    $leaveType = DB::table('leave_types')
                        ->select('allow_multiple_entitlements_for_the_same_period')
                        ->where('name_of_leave_type', $this->selected_leave_type)
                        ->first();

                    // if ($leaveType && !$leaveType->allow_multiple_entitlements_for_the_same_period) {
                    //     return redirect(route('leave.entitlement'))->with('message.warning', 'Multiple Entitlements not Allowed for this leave period');
                    // }

                    if ($leaveType && $leaveType->allow_multiple_entitlements_for_the_same_period) {

                        $leave_type = LeaveType::query()
                            ->where('name_of_leave_type', $this->selected_leave_type)
                            ->first();
                        $allocated_days = $leave_type->maximum_consecutive_days_taken;
                        // If allowed, create a new entitlement for the employee
                        $entitlement = EntitlementModel::create([
                            'employee_id' => $employee_id,
                            'emp_id' => $user->emp_id,
                            'name' => $employee_name,
                            'maximum_consecutive_days_taken' => $this->maximum_consecutive_days_taken,
                            'leave_period_id' => $this->leave_period_id,
                            'days_allocated' => $allocated_days,
                            'carry_over_expiry_date' => $this->carry_over_expiry_date,
                            'previous_leave_balance' => $this->previous_leave_balance ? $this->entitlement->previous_leave_balance ?? now() : null,
                            'leave_type' => $this->selected_leave_type,
                        ]);
                    } else {
                        // If not allowed, check if an entitlement already exists for the same period and leave type
                        $existingEntitlement = EntitlementModel::where('employee_id', $employee_id)
                            ->where('leave_period_id', $this->leave_period_id)
                            ->where('leave_type', $this->selected_leave_type)
                            ->exists();
                        if ($existingEntitlement) {
                            return redirect(route('leave.entitlement'))->with('message.warning', 'Entitlement already exists for this employee');
                        }

                        // Create a new entitlement only if one does not already exist
                        else {
                            $leave_type = LeaveType::query()
                                ->where('name_of_leave_type', $this->selected_leave_type)
                                ->first();
                            $allocated_days = $leave_type->maximum_consecutive_days_taken;
                            $entitlement = EntitlementModel::create([
                                'employee_id' => $employee_id,
                                'emp_id' => $user->emp_id,
                                'name' => $employee_name,
                                'maximum_consecutive_days_taken' => $this->maximum_consecutive_days_taken,
                                'leave_period_id' => $this->leave_period_id,
                                'days_allocated' => $allocated_days,
                                'carry_over_expiry_date' => $this->carry_over_expiry_date,
                                'previous_leave_balance' => $this->previous_leave_balance ? $this->entitlement->previous_leave_balance ?? now() : null,
                                'leave_type' => $this->selected_leave_type,
                            ]);
                        }
                    }
                }
            }
        }

        // Mark the selected leave period as used
        if ($this->leave_period_id !== -1) {
            EntitlementModel::where('leave_period_id', $this->leave_period_id)->update(['used' => true]);
        }

        return redirect(route('leave.entitlements.view'))->with('message.success', 'Leave Entitlement Saved Successfully');
    }
}
