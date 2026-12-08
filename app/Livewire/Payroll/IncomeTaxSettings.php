<?php

namespace App\Livewire\Payroll;

use App\Models\IncomeTax as IncomeModel;
use Livewire\Component;

class IncomeTaxSettings extends Component
{
    public $nhif_relief;

    public $pension_fund;

    public $home_ownership_savings_plan;

    public $january_to_november;

    public $allowable_owner_occupier_intereset_december;

    public $personal_relief;

    public $max_allowed_relief;

    public $january_to_march;

    public $april_to_june;

    public $july_to_september;

    public $december_mkir;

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

    public function mount() {}

    public function rules(): array
    {
        return [

            'first_band_threshold' => 'required|numeric',

            'second_band_threshold' => 'required|numeric',

            'third_band_threshold' => 'required|numeric',

            'fourth_band_threshold' => 'required|numeric',

            'personal_relief' => 'required|numeric',

            'first_band_percentage' => 'required|numeric',

            'second_band_percentage' => 'required|numeric',

            'third_band_percentage' => 'required|numeric',

            'fourth_band_percentage' => 'required|numeric',

            'excess_band_percentage' => 'required|numeric',
        ];
    }

    public function render()
    {

        $incometax = IncomeModel::get();

        return view('livewire.payroll.settings.income-tax-settings', compact('incometax'));
    }

    public function store()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $new_incometax = IncomeModel::create([
                'nhif_relief' => $this->nhif_relief,
                'pension_fund' => $this->pension_fund,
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
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
        }

        return redirect(route('income-taxes'))->with('message.success', 'Income Tax Settings Updated Successfully');
    }
}
