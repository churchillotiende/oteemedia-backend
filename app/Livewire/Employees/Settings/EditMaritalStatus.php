<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\MaritalStatus;
use Livewire\Component;

class EditMaritalStatus extends Component
{
    public $marital_status;

    public $name;

    public function mount(?int $id = null): void
    {
        $this->marital_status = $id ? MaritalStatus::findOrFail($id) : new MaritalStatus;
        $this->name = $this->marital_status->name;
    }

    protected $rules = [

        'name' => 'required|string',
    ];

    public function render()
    {
        return view('livewire.employees.settings.edit-marital-status');
    }

    public function store()
    {

        $this->validate();

        try {
            \DB::beginTransaction();
            $this->marital_status->name = $this->name;
            $this->marital_status->save();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('marital-status.list'))->with('message.success', 'Record saved successfully');
    }
}
