<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\PositionLevel;
use Livewire\Component;

class EditPositionLevel extends Component
{
    public $name;

    public $position_level;

    public function mount(?int $id = null): void
    {
        $this->position_level = $id ? PositionLevel::findOrFail($id) : new PositionLevel;
        $this->name = $this->position_level->name;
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
        return view('livewire.employees.settings.edit-position-level');
    }

    public function store()
    {
        $this->validate();
        try {
            \DB::beginTransaction();
            $this->position_level->name = $this->name;
            $this->position_level->save();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('position-level.list'))->with('message.success', 'Record saved successfully');
    }
}
