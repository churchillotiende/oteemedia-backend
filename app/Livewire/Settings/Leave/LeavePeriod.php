<?php

namespace App\Livewire\Settings\Leave;

use App\Models\LeavePeriod as PeriodModel;
use Livewire\Component;

class LeavePeriod extends Component
{
    public $leave_period_name;

    public $leave_period_start_date;

    public $leave_period_end_date;

    public $leave_period_status;

    public function rules(): array
    {
        return [
            'leave_period_name' => 'required|string',
            'leave_period_start_date' => 'required|date',
            'leave_period_end_date' => 'required|date|after_or_equal:leave_period_start_date',
            'leave_period_status' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'leave_period_end_date.after_or_equal' => 'End date must be after or equal to start date.',
        ];
    }

    public function render()
    {
        return view('livewire.settings.leave.leave-period');
    }

    public function store()
    {

        $this->validate();
        if ($this->leave_period_status === 'Open') {
            // Check if there is already an open leave period
            $existingOpenPeriod = PeriodModel::where('leave_period_status', 'Open')->first();

            if ($existingOpenPeriod) {
                return redirect()->back()->with('message.warning', 'Only one Leave Period Should be Open at a time');
            }
        }
        try {
            \DB::beginTransaction();

            $leave_period = PeriodModel::create([
                'leave_period_name' => $this->leave_period_name,
                'leave_period_start_date' => $this->leave_period_start_date,
                'leave_period_end_date' => $this->leave_period_end_date,
                'leave_period_status' => $this->leave_period_status ?? 'Closed',
            ]);
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
        }

        return redirect(route('leave.periods.view'))->with('message.success', 'Record Updated Successfully');
    }
}
