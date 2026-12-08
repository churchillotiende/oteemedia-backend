<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\Gender as GenderModel;
use Livewire\Component;

class Gender extends Component
{
    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $gender = GenderModel::findOrFail($this->deleteId);
        $gender->delete();

        return redirect()->route('gender.list')->with('message.success', 'Gender has beeen deleted successfully');
    }

    public function render()
    {
        $genders = GenderModel::query()
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.employees.settings.gender', compact('genders'));
    }
}
