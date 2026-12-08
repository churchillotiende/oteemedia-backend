<?php

namespace App\Livewire\Employees\Leave;

use App\Models\LeavePeriod;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditLeavePeriod extends Component
{
    public $leave_period_name;

    public $leave_period_start_date;

    public $leave_period_end_date;

    public $leave_period_status;

    public $leave_period;

    public function rules(): array
    {
        return [
            'leave_period_name' => 'required',
            'leave_period_start_date' => 'required|date',
            'leave_period_end_date' => 'required|date|after_or_equal:leave_period_start_date',
            'leave_period_status' => 'string|required',
        ];
    }

    public function mount(?int $id = null)
    {
        $this->leave_period = $id ? LeavePeriod::query()
            ->findOrFail($id) : new LeavePeriod;
        $this->leave_period_name = $this->leave_period->leave_period_name;
        $this->leave_period_start_date = $this->leave_period->leave_period_start_date;
        $this->leave_period_end_date = $this->leave_period->leave_period_end_date;
        $this->leave_period_status = $this->leave_period->leave_period_status;
    }

    public function render()
    {
        return view('livewire.employees.leave.edit-leave-period');
    }

    public function store()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $this->leave_period->leave_period_name = $this->leave_period_name;
            $this->leave_period->leave_period_end_date = $this->leave_period_end_date;
            $this->leave_period->leave_period_status = $this->leave_period_status;
            $this->leave_period->leave_period_start_date = $this->leave_period_start_date;

            $this->leave_period->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }

        return redirect()->route('leave.periods.view')->with('message.success', 'Record updated successfully');
    }
}
