<?php

namespace App\Livewire\Payroll;

use App\Models\Department;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CurrencyConversionSettings extends Component
{
    // public $department;

    public function render()
    {

        // $designations = DB::table('designations')->get();
        return view('livewire.payroll.settings.currency-conversion-settings');
    }

    // public function store()
    // {
    //     $this->validate([
    //         'department' => 'required',
    //     ]);

    //     $new_department = Department::create([
    //         'department' => $this->department,
    //     ]);

    //     $new_department->save();

    //     // DB::table('departments')->insert([
    //     //     'department' => $this->department,
    //     //     'created_at' => date('Y-m-d H:i:s'),
    //     //     'updated_at' => date('Y-m-d H:i:s'),
    //     // ]);
    //     return redirect(route('department'));
    // }
}
