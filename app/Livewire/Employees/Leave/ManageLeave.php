<?php

namespace App\Livewire\Employees\Leave;

use App\Mail\LeaveRequest;
use App\Mail\LeaveRequestDelegated;
use App\Models\Employee;
use App\Models\Entitlement;
use App\Models\FirstLevelApproval;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\LeavePeriod;
use App\Models\LeaveType;
use App\Notifications\LeaveRequestNotification;
use Carbon\Carbon;
use DB;
use Livewire\Component;
use Mail;
use Notification;

class ManageLeave extends Component
{
    public $employee_id;

    public $name;

    public $delegated_to = -1;

    public $leave_type = -1;

    public $applicants_comment;

    public $start_date;

    public $end_date;

    public $no_of_days;

    public $type;

    public $emp_id;

    public ?float $number_of_remaining_days;

    public function rules(): array
    {
        return [
            'delegated_to' => 'string|required',
            'leave_type' => 'string|required',
            'applicants_comment' => 'nullable|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'no_of_days' => 'required',
        ];
    }

    public function mount()
    {

        $this->start_date = now()->addDay()->format('Y-m-d');
        $this->end_date = now()->addDay()->format('Y-m-d');
        $employee = auth()->user()->employee;

        $this->emp_id = $employee?->emp_id;
        $this->name = auth()->user()->name;
    }

    // public function validateStartDate()
    // {
    //     $today = new \Date();
    //     $selectedDate = new \Date($this->start_date);

    //     if ($selectedDate <= $today) {
    //         return 'Start date cannot be today or in the past.';
    //     }
    // }

    public function render()
    {
        $users = Employee::query()
            ->where('id', '!=', auth()->user()->id)
            ->get();

        $leave_periods = LeavePeriod::query()
            ->get();

        $leave_entitlements = Entitlement::query()
            ->where('employee_id', auth()->user()?->employee?->id)
            ->get();

        return view('livewire.employees.leave.manage-leave', compact('users', 'leave_periods', 'leave_entitlements'));
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'employee_id') {
            $user = Employee::where('id', $this->employee_id)->first();

            if ($user) {
                $this->name = $user->name;
            } else {
                $this->name = null;
            }
        }

        if ($propertyName === 'name' && $this->name) {
            $user = Employee::where('name', $this->name)->first();

            if ($user) {
                $this->employee_id = $user->id;
            } else {
                $this->employee_id = null;
            }
        }

        // if ($propertyName === 'leave_type') {
        //     $type = LeaveType::where(' name_of_leave_type', $this->leave_type)->first();
        //     if ($type) {
        //         $this->no_of_days <= $type->maximum_consecutive_days_taken;
        //     }
        // }

        // Your existing code...

        if ($propertyName === 'leave_type') {
            $this->type = LeaveType::where('name_of_leave_type', $this->leave_type)->first();
            $maximum_days = $this->type->maximum_consecutive_days_taken;
            $employee = auth()->user()->employee->name;

            $leave_request = Leave::query()
                ->select('employee', DB::raw('SUM(no_of_days) as total_days'))
                ->where('employee', 'like', '%'.$employee.'%')
                ->where('leave_type', $this->leave_type)
                ->groupBy('employee')
                ->first();

            if ($leave_request) {
                $total_days = $leave_request->getAttribute('total_days') ?? 0;
                $this->number_of_remaining_days = floatval($maximum_days) - floatval($total_days);
            } else {
                $this->number_of_remaining_days = $maximum_days;
            }

        }
    }

    public function calculateNoOfDays()
    {
        $holidays = Holiday::query()
            ->get();

        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);
        $total_days = $end->diffInDays($start) + 1;

        // foreach($holidays as $key=>$holiday){

        //     $holidayDate = Carbon::parse($holiday->date_holiday);

        //     // Check if the holiday falls within the leave period

        //     if($holidayDate->between($start,$end)){
        //         // Substract the holiday from the total Holidays
        //         $total_days--;
        //     }
        // }

        for ($day = 0; $day <= $total_days; $day++) {
            $current_date = $start->copy()->addDays($day);
            // Check if the current_date is a weekend

            if ($this->isWeekend($current_date) || $this->isHoliday($current_date, $holidays)) {
                $total_days--;
            }
        }
        // Set the Calculated No of Days

        $this->no_of_days = $total_days;

        if ($this->no_of_days > $this->number_of_remaining_days) {
            // Throw a warning message
            return redirect(route('leave.manage'))->with('message.warning', 'No Of Days Cannot Exceed    Days Remaining');
        }
    }

    public function isWeekend($date)
    {
        return in_array($date->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]);
    }

    public function isHoliday($date, $holidays)
    {
        return $holidays->contains('date', $date->toDateString());
    }

    public function store()
    {
        $this->validate();

        try {

            $leave_type = LeaveType::query()
                ->where('name_of_leave_type', $this->leave_type)->first();

            $total_days_taken = Leave::query()
                ->where('employee_id', auth()->user()->employee->id)
                ->where('leave_type', $this->leave_type)
                ->sum('no_of_days');

            $remaining_days = (int) $leave_type->maximum_consecutive_days_taken - (int) $total_days_taken;

            $new_request = Leave::create([
                'employee_id' => auth()->user()->employee->id,
                'emp_id' => $this->emp_id,
                'leave_type' => $this->leave_type,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'no_of_days' => $this->no_of_days,
                'delegated_to' => $this->delegated_to,
                'employee' => auth()->user()->name,
                'comments' => $this->applicants_comment,
                'number_of_days_remaining' => $remaining_days,
            ]);

            $first_level_approval = FirstLevelApproval::create([
                'employee_id' => auth()->user()->employee->id,
                'emp_id' => $this->emp_id,
                'leave_reason' => $this->applicants_comment,
                'leave_type' => $this->leave_type,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'no_of_days' => $this->no_of_days,
                'leave_id' => $new_request->id,
                'delegated_to' => $this->delegated_to,
                'employee' => auth()->user()->name,
                'status' => 'created',
            ]);

            $delegated_to_email = Employee::where('name', 'like', "%{$this->delegated_to}%")
                ->value('email');

            Mail::to(auth()->user()->email)->send(new LeaveRequest($new_request));

            if ($delegated_to_email) {
                Mail::to($delegated_to_email)->send(new LeaveRequestDelegated($new_request));
            }

            if (auth()->user()) {
                Notification::send(auth()->user(), new LeaveRequestNotification($new_request));
            }

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('leave.requests.view'))->with('message.success', 'Request Submitted Successfully');
    }
}
