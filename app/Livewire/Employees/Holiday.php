<?php

namespace App\Livewire\Employees;

use App\Models\Holiday as HolidayModel;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Livewire\Component;

class Holiday extends Component
{
    // public $holiday;

    /** holidays page */
    public $today_date;

    public $deleteId;

    public function mount()
    {
        $this->today_date = Carbon::today()->format('d-m-Y');
    }

    public function render()
    {
        $holiday = HolidayModel::all();

        return view('livewire.employees.holiday', compact('holiday'));
    }

    public function get_form()
    {

        return view('livewire.employees.store-holiday');
    }

    /** save record */
    public function saveRecord(Request $request)
    {
        $request->validate([
            'nameHoliday' => 'required|string|max:255',
            'holidayDate' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $holiday = new HolidayModel;
            $holiday['name_holiday'] = $request->nameHoliday;
            $holiday['date_holiday'] = $request->holidayDate;
            $holiday->save();

            DB::commit();
            // Toastr::success('Create new holiday successfully :)', 'Success');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            // Toastr::error('Add Holiday fail :)', 'Error');

            return redirect()->back();
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $holiday_to_be_deleted = HolidayModel::findOrFail($this->deleteId);

        $holiday_to_be_deleted->delete();

        return redirect(route('holidays'))->with('message.success', 'Holiday Deleted Successfully');
    }

    /** update record */
    public function updateRecord(Request $request)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $holidayName = $request->holidayName;
            $holidayDate = $request->holidayDate;

            $update = [

                'id' => $id,
                'name_holiday' => $holidayName,
                'date_holiday' => $holidayDate,
            ];

            HolidayModel::where('id', $request->id)->update($update);
            DB::commit();
            // Toastr::success('Holiday updated successfully :)', 'Success');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            // Toastr::error('Holiday update fail :)', 'Error');

            return redirect()->back();
        }
    }
}
