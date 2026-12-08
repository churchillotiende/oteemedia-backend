<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\Gender;
use Livewire\Component;

class EditGender extends Component
{
    public $gender_data;

    public $name;

    public function mount(?int $id = null): void
    {

        $this->gender_data = $id ? Gender::findOrFail($id) : new Gender;
        $this->name = $this->gender_data->name;
    }

    protected $rules = [

        'name' => 'required|string',
    ];

    public function render()
    {
        return view('livewire.employees.settings.edit-gender');
    }

    public function store()
    {

        $this->validate();
        try {
            \DB::beginTransaction();
            $this->gender_data->name = $this->name;
            $this->gender_data->save();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('gender.list'))->with('message.success', 'Record saved successfully');
    }
}
