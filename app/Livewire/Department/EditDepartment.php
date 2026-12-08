<?php

namespace App\Livewire\Department;

use App\Models\Department;
use Livewire\Component;

class EditDepartment extends Component
{
    public ?string $department;

    public ?Department $dept;

    public function mount(?int $id = null): void
    {
        // $this->dept = Department::findOrFail($id);
        // $this->department = $this->dept->name;

        $this->dept = $id
                    ? Department::findOrFail($id)
                    : new Department;
        $this->department = $this->dept->name;

    }

    public function render()
    {

        return view('livewire.department.edit-department');
    }

    public function update()
    {
        $this->dept->name = $this->department;
        $this->dept->save();

        return redirect()->route('department');
    }
}
