<?php

namespace App\Livewire\Settings\Shared;

use App\Models\Shared\IdAutoGeneration as SharedIdAutoGeneration;
use Livewire\Component;

class IdAutoGeneration extends Component
{
    public $prefix;

    public $digit;

    public $start_from;

    public $name;

    public $auto;

    public $deactivated;

    public function mount()
    {
        $this->auto = SharedIdAutoGeneration::query()
            ->first();

        if ($this->auto === null) {
            // If it is null, create a new instance
            $this->auto = new SharedIdAutoGeneration;
        }
        $this->prefix = $this->auto->prefix;
        $this->digit = $this->auto->digit;
        $this->start_from = $this->auto->start_from;
        $this->deactivated = (bool) $this->auto->deactivated;
    }

    public function render()
    {
        return view('livewire.settings.shared.id-auto-generation');
    }

    public function rules(): array
    {
        return [
            'prefix' => 'required',
            'digit' => 'required',
            'start_from' => 'required',
        ];
    }

    public function store()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $this->auto->prefix = $this->prefix;
            $this->auto->digit = $this->digit;
            $this->auto->start_from = $this->start_from;
            $this->auto->name = 'Employee Auto Generation';
            $this->auto->deactivated = $this->deactivated ? $this->auto->deactivated ?? now() : null;
            $this->auto->save();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
        }

        return redirect(route('id-auto-generation.edit'))->with('message.success', 'Records saved Successfully');
    }
}
