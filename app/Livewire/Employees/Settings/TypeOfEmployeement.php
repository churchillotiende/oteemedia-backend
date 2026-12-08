<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\TypeOfEmployeement as TypeOfEmploymentModel;
use Livewire\Component;

class TypeOfEmployeement extends Component
{
    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $gender = TypeOfEmploymentModel::findOrFail($this->deleteId);
        $gender->delete();

        return redirect()->route('type-of-employeement.list')->with('message.success', 'Record has beeen deleted successfully');
    }

    public function render()
    {
        $type_of_employments = TypeOfEmploymentModel::query()
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.employees.settings.type-of-employeement', compact('type_of_employments'));
    }
}
