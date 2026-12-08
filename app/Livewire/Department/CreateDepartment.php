<?php

namespace App\Livewire\Department;

use App\Models\Department;
use Livewire\Component;

class CreateDepartment extends Component
{
    public $name;

    public function render()
    {

        return view('livewire.department.store');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
        ];
    }

    public function store()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $department = Department::create([
                'name' => $this->name,
            ]);

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect(route('department'))->with('message.success', 'Department created successfully');
    }
}
