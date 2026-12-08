<?php

namespace App\Livewire\Department;

use App\Models\Department as DepartmentModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Department extends Component
{
    public $deleteId;

    public function render()
    {
        $departments = DB::table('departments')->get();

        return view('livewire.department.department', compact('departments'));
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $department = DepartmentModel::findorfail($this->deleteId);

        $department->delete();

        return redirect(route('department'))->with('message.success', ' Department deleted sccessfully');
    }
}
