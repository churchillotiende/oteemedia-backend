<?php

namespace App\Livewire\Designation;

use App\Models\Designation;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditDesignation extends Component
{
    public $name;

    public $department_id;

    public $id;

    public $designation;

    public function mount($id)
    {
        $this->designation = Designation::find($id);
        $this->name = $this->designation->name;
        $this->department_id = $this->designation->department_id;
    }

    public function render()
    {
        $departments = DB::table('departments')->get();

        return view('livewire.designation.edit', ['departments' => $departments]);
    }

    public function update()
    {
        $this->designation->name = $this->name;
        $this->designation->department_id = $this->department_id;
        $this->designation->save();
        session()->flash('message', 'Designation updated successfully!');

        return redirect()->route('designation')->with('message.success', 'Designation updated successfully');
    }
}
