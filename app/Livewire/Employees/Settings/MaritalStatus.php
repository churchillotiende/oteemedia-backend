<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\MaritalStatus as MaritalStatusModel;
use Livewire\Component;

class MaritalStatus extends Component
{
    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $status = MaritalStatusModel::findOrFail($this->deleteId);
        $status->delete();

        return redirect()->route('marital-status.list')->with('message.success', 'Record has beeen deleted successfully');
    }

    public function render()
    {
        $marital_statuses = MaritalStatusModel::query()
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.employees.settings.marital-status', compact('marital_statuses'));
    }
}
