<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\Advance;
use Exception;
use Livewire\Component;

class SalaryAdvanceSetting extends Component
{
    public $advance_percent;

    public $advance;

    public function mount()
    {
        $this->advance = Advance::query()
            ->first();

        if ($this->advance === null) {
            // If it is null, create a new instance
            $this->advance = new Advance;
        }
        $this->advance_percent = $this->advance->advance_percent;
    }

    public function render()
    {
        return view('livewire.employees.settings.salary-advance-setting');
    }

    public function rules(): array
    {
        return [
            'advance_percent' => 'required|numeric',
        ];
    }

    public function store()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $this->advance->advance_percent = $this->advance_percent;
            $this->advance->save();
            \DB::commit();
        } catch (Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('advance-setting.edit'))->with('message.success', 'Advance Updated Successfully');
    }
}
