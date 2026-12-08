<?php

namespace App\Livewire;

use App\Models\IncomeTax;
use Livewire\Component;

class EditIncomeTax extends Component
{
    public $nhif_relief;

    public $personal_relief;

    public $max_allowed_relief;

    public $first_band_threshold;

    public $second_band_threshold;

    public $third_band_threshold;

    public $fourth_band_threshold;

    public $excess_band_threshold;

    public $first_band_percentage;

    public $second_band_percentage;

    public $third_band_percentage;

    public $fourth_band_percentage;

    public $excess_band_percentage;

    public $incometax;

    public function mount(?int $id = null)
    {
        $this->incometax = $id ? IncomeTax::findOrFail($id)
        : new IncomeTax;

        $this->nhif_relief = $this->incometax->nhif_relief;

        $this->personal_relief = $this->incometax->personal_relief;

        $this->max_allowed_relief = $this->incometax->max_allowed_relief;

        $this->first_band_threshold = $this->incometax->first_band_threshold;

        $this->second_band_threshold = $this->incometax->second_band_threshold;

        $this->third_band_threshold = $this->incometax->third_band_threshold;

        $this->fourth_band_threshold = $this->incometax->fourth_band_threshold;

        $this->excess_band_threshold = $this->incometax->excess_band_threshold;

        $this->first_band_percentage = $this->incometax->first_band_percentage;

        $this->second_band_percentage = $this->incometax->second_band_percentage;

        $this->third_band_percentage = $this->incometax->third_band_percentage;

        $this->fourth_band_percentage = $this->incometax->fourth_band_percentage;

        $this->excess_band_percentage = $this->incometax->excess_band_percentage;
    }

    public function render()
    {
        return view('livewire.edit-income-tax');
    }

    public function update()
    {

        $this->incometax->update([
            'nhif_relief' => $this->nhif_relief,
            'personal_relief' => $this->personal_relief,
            'max_allowed_relief' => $this->max_allowed_relief,
            'first_band_threshold' => $this->first_band_threshold,
            'second_band_threshold' => $this->second_band_threshold,
            'third_band_threshold' => $this->third_band_threshold,
            'fourth_band_threshold' => $this->fourth_band_threshold,
            'excess_band_threshold' => $this->excess_band_threshold,
            'first_band_percentage' => $this->first_band_percentage,
            'second_band_percentage' => $this->second_band_percentage,
            'third_band_percentage' => $this->third_band_percentage,
            'fourth_band_percentage' => $this->fourth_band_percentage,
            'excess_band_percentage' => $this->excess_band_percentage,
        ]);

        return redirect(route('income-taxes'))->with('message.success', 'Icome Tax Updated Successfully');
    }
}
