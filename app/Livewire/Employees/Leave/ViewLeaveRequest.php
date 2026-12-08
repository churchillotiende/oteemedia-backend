<?php

namespace App\Livewire\Employees\Leave;

use App\Models\Employee;
use App\Models\FirstLevelApproval;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\LeavePeriod;
use App\Models\LeaveType;
use Carbon\Carbon;
use Livewire\Component;

class ViewLeaveRequest extends Component
{
    public $employee_id;

    public $name;

    public $delegated_to;

    public $leave_type;

    public $applicants_comment;

    public $start_date;

    public $end_date;

    public $no_of_days;

    public $leave_request;

    public $first_level_leave;

    public $today_date;

    public function mount($id)
    {
        $this->leave_request = Leave::where('id', $id)->first();
        $this->first_level_leave = FirstLevelApproval::where('leave_id', $id)->first();
        $this->employee_id = $this->leave_request->employee_id;
        $employee = Employee::query()
            ->where('id', $this->leave_request->employee_id)
            ->first();
        $this->employee_id = $employee->emp_id;

        $this->name = $this->leave_request->employee;
        $this->delegated_to = $this->leave_request->delegated_to;
        $this->leave_type = $this->leave_request->leave_type;
        $this->applicants_comment = $this->leave_request->comments;
        $this->start_date = $this->leave_request->start_date;
        $this->end_date = $this->leave_request->end_date;
        $this->no_of_days = $this->leave_request->no_of_days;
        $this->today_date = Carbon::now()->format('Y-m-d');
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|string',
            'name' => 'required|string',
            'delegated_to' => 'required|string',
            'leave_type' => 'required|string',
            'applicants_comment' => 'nullable|string',
            'start_date' => 'date|required|after_or_equal:today_date',
            'end_date' => 'string|required',
            'no_of_days' => 'required',
        ];
    }

    public function render()
    {
        $users = Employee::query()
            ->get();

        $leave_periods = LeavePeriod::query()
            ->get();

        $leave_types = LeaveType::query()
            ->get();

        return view('livewire.employees.leave.view-leave-request', compact('users', 'leave_periods', 'leave_types'));
    }

    public function store()
    {
        $employee = Employee::query()
            ->where('emp_id', $this->employee_id)
            ->first();

        $employee_id = $employee->id;
        $this->validate();

        try {

            $this->leave_request->update([
                'employee_id' => $employee_id,
                'leave_type' => $this->leave_type,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'no_of_days' => $this->no_of_days,
                'delegated_to' => $this->delegated_to,
                'employee' => $this->name,
                'comments' => $this->applicants_comment,
            ]);

            $this->first_level_leave->update([
                'employee_id' => $employee_id,
                'leave_reason' => $this->applicants_comment,
                'leave_type' => $this->leave_type,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'no_of_days' => $this->no_of_days,
                'leave_id' => $this->leave_request->id,
                'delegated_to' => $this->delegated_to,
                'employee' => $this->name,
                'status' => 'created',
            ]);

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('leave.requests.view'))->with('message.success', 'Request Updated Successfully');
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
    }

    public function calculateNoOfDays()
    {
        $holidays = Holiday::query()
            ->get();

        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);
        $total_days = $end->diffInDays($start);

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
    }

    public function isWeekend($date)
    {
        return in_array($date->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]);
    }

    public function isHoliday($date, $holidays)
    {
        return $holidays->contains('date', $date->toDateString());
    }
}
