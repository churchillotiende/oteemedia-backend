<?php

namespace App\Livewire\Employees;

use App\Models\Holiday as HolidayModel;
use Livewire\Component;

class EditHoliday extends Component
{
    public $holiday;

    public $nameHoliday;

    public $holidayDate;

    /** holidays page */
    public $today_date;

    public function mount(?int $id = null): void
    {
        $this->holiday = HolidayModel::findorfail($id);
        $this->nameHoliday = $this->holiday['name_holiday'];
        $this->holidayDate = $this->holiday['date_holiday'];
    }

    public function render()
    {
        $holiday = HolidayModel::all();

        return view('livewire.employees.edit-holiday', compact('holiday'));
    }

    /** update record */
    public function update()
    {
        $this->holiday->name_holiday = $this->nameHoliday;
        $this->holiday->date_holiday = $this->holidayDate;
        $this->holiday->save();

        return redirect(route('holidays'))->with('message.success', 'Holiday Updated Successfully');
    }
}
