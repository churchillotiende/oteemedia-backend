<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\TypeOfEmployeement;
use Livewire\Component;

class EditTypeOfEmployeement extends Component
{
    public $type_of_employeement;

    public $name;

    public function mount(?int $id = null): void
    {
        $this->type_of_employeement = $id ? TypeOfEmployeement::findOrFail($id) : new TypeOfEmployeement;
        $this->name = $this->type_of_employeement->name;
    }

    protected $rules = [

        'name' => 'required|string',
    ];

    protected $messages = [
        'name.required' => 'The name field is required.',
        'name.string' => 'The name must be a string.',
    ];

    public function render()
    {
        return view('livewire.employees.settings.edit-type-of-employeement');
    }

    public function store()
    {
        $this->validate();
        try {
            \DB::beginTransaction();
            $this->type_of_employeement->name = $this->name;
            $this->type_of_employeement->save();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('type-of-employeement.list'))->with('message.success', 'Record saved successfully');
    }
}
