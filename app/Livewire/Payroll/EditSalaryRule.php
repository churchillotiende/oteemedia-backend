<?php

namespace App\Livewire\Payroll;

use App\Models\Payroll\SalaryRule;
use Livewire\Component;

class EditSalaryRule extends Component
{
    public ?SalaryRule $salaryRule;

    public ?string $name;

    public ?string $type;

    public ?float $amount;

    public ?string $amount_type;

    public ?bool $is_taxable;

    public ?string $deducts_from;

    public ?float $employer_amount;

    public ?float $cap_limit;

    public function rules(): array
    {
        $amount_rules = ['required', 'numeric', 'min:0'];
        $employer_amount_rules = ['nullable', 'numeric', 'min:0'];
        if ($this->amount_type == 'percentage') {
            $amount_rules[] = 'max:100';
            $employer_amount_rules[] = 'max:100';
        }

        return [
            'name' => 'required|string',
            'type' => 'required|string',
            'amount_type' => 'required|string',
            'amount' => $amount_rules,
            'employer_amount' => $employer_amount_rules,
            'cap_limit' => 'nullable|numeric',
            'is_taxable' => 'nullable|boolean',
            'deducts_from' => 'nullable|string',
        ];
    }

    public function mount(?int $salary_rule_id = null): void
    {
        $this->salaryRule = $salary_rule_id
            ? SalaryRule::query()->findOrFail($salary_rule_id)
            : new SalaryRule;

        $this->name = $this->salaryRule->name;
        $this->type = $this->salaryRule->type ?? '';
        $this->amount = $this->salaryRule->amount;
        $this->amount_type = $this->salaryRule->amount_type ?? '';
        $this->is_taxable = $this->salaryRule->is_taxable ?? false;
        $this->deducts_from = $this->salaryRule->deducts_from ?? '';
        $this->employer_amount = $this->salaryRule->employer_amount;
        $this->cap_limit = $this->salaryRule->cap_limit;
    }

    public function render()
    {
        return view('livewire.payroll.edit-salary-rule');
    }

    public function submit()
    {
        $this->validate();

        $this->salaryRule->name = $this->name;
        $this->salaryRule->type = $this->type;
        $this->salaryRule->amount = $this->amount;
        $this->salaryRule->amount_type = $this->amount_type;
        $this->salaryRule->is_taxable = $this->is_taxable;
        $this->salaryRule->deducts_from = $this->deducts_from;
        $this->salaryRule->employer_amount = $this->employer_amount ?? null;
        $this->salaryRule->cap_limit = $this->cap_limit ?? null;
        $this->salaryRule->save();

        return redirect()->route('payroll.salary-rules')->with('message.success', 'Record saved successfully');
    }
}
