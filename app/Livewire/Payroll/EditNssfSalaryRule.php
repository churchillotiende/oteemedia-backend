<?php

namespace App\Livewire\Payroll;

use App\Models\Payroll\NssfSalaryRule;
use Livewire\Component;

class EditNssfSalaryRule extends Component
{
    public ?NssfSalaryRule $nssfRule;

    public ?float $tier_one_upper_limit;

    public ?float $tier_one_employee_pc;

    public ?float $tier_one_employer_pc;

    public ?float $tier_two_employee_pc;

    public ?float $tier_two_employer_pc;

    public ?float $total_amount_cap;

    public array $rules = [
        'tier_one_upper_limit' => 'required|numeric|min:0',
        'tier_one_employee_pc' => 'required|numeric|min:0|max:100',
        'tier_one_employer_pc' => 'required|numeric|min:0|max:100',
        'tier_two_employee_pc' => 'required|numeric|min:0|max:100',
        'tier_two_employer_pc' => 'required|numeric|min:0|max:100',
        'total_amount_cap' => 'required|numeric|min:0',
    ];

    public function mount()
    {
        $this->nssfRule = NssfSalaryRule::query()->firstOrNew();

        $this->tier_one_upper_limit = $this->nssfRule->tier_one_upper_limit;
        $this->tier_one_employee_pc = $this->nssfRule->tier_one_employee_pc;
        $this->tier_one_employer_pc = $this->nssfRule->tier_one_employer_pc;
        $this->tier_two_employee_pc = $this->nssfRule->tier_two_employee_pc;
        $this->tier_two_employer_pc = $this->nssfRule->tier_two_employer_pc;
        $this->total_amount_cap = $this->nssfRule->total_amount_cap;
    }

    public function render()
    {
        return view('livewire.payroll.edit-nssf-salary-rule');
    }

    public function submit()
    {
        $this->validate();

        $this->nssfRule->tier_one_upper_limit = $this->tier_one_upper_limit;
        $this->nssfRule->tier_one_employee_pc = $this->tier_one_employee_pc;
        $this->nssfRule->tier_one_employer_pc = $this->tier_one_employer_pc;
        $this->nssfRule->tier_two_employee_pc = $this->tier_two_employee_pc;
        $this->nssfRule->tier_two_employer_pc = $this->tier_two_employer_pc;
        $this->nssfRule->total_amount_cap = $this->total_amount_cap;
        $this->nssfRule->save();

        return redirect()->route('payroll.settings.nssf')->with('message.success', 'Record saved successfully');
    }
}
