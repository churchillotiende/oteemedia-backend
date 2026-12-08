<?php

namespace App\Livewire\Employees;

use App\Models\Holiday as HolidayModel;
use Carbon\Carbon;
use DB;
use Livewire\Component;

class StoreHoliday extends Component
{
    public $nameHoliday;

    public $holidayDate;

    public $today_date;

    public $holiday;

    public function mount(?int $id = null): void
    {
        $this->today_date = Carbon::today()->format('d-m-Y');

        $this->holiday = $id ? HolidayModel::query()->findOrFail($id)
            : new HolidayModel;

        $this->nameHoliday = $this->holiday->name_holiday;
        $this->holidayDate = $this->holiday->date_holiday;
    }

    public function rules()
    {
        return [
            'nameHoliday' => 'required|string',
            'holidayDate' => 'required|date|after_or_equal:today_date',
        ];
    }

    public function render()
    {

        return view('livewire.employees.store-holiday');
    }

    public function saveRecord()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $this->holiday->name_holiday = $this->nameHoliday;
            $this->holiday->date_holiday = $this->holidayDate;
            $this->holiday->save();

            DB::commit();

            return redirect()->route('holidays')->with('message.success', 'Holiday saved successfully');
        } catch (\Exception $e) {
            DB::rollback();
        }
    }
}
