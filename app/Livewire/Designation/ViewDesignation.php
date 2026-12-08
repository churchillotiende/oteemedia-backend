<?php

namespace App\Livewire\Designation;

use App\Models\Designation;
use Livewire\Component;

class ViewDesignation extends Component
{
    public $deleteId;

    public function render()
    {
        $designations = Designation::query()
            ->with('department:id,name')
            ->orderByDesc('id')
            ->get();

        return view('livewire.designation.view-designation', compact('designations'));
    }

    public function confirmDelete($id)
    {

        $this->deleteId = $id;
    }

    public function delete()
    {
        $department_to_be_deleted = Designation::findOrFail($this->deleteId);

        $department_to_be_deleted->delete();

        return redirect(route('designation'))->with('message.success', 'Designation deleted Successfully');
    }
}
