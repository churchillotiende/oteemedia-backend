<?php

namespace App\Livewire\Designation;

use App\Models\Designation;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Store extends Component
{
    public $name;

    public $department_id = -1;

    public function render()
    {
        $departments = DB::table('departments')->get();

        return view('livewire.designation.store', compact('departments'));
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
            'department_id' => 'required',
        ]);

        try {
            $new_designation = Designation::create([
                'department_id' => $this->department_id,
                'name' => $this->name,
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('designation'))->with('message.success', 'Record saved successfully');
    }
}
