<?php

namespace App\Livewire\Payroll;

use App\Models\Payroll\PayeSalaryRule;
use App\Models\Payroll\PayeSalaryRuleTier;
use Livewire\Component;

class EditPayeSalaryRule extends Component
{
    public ?PayeSalaryRule $payeRule;

    public ?float $relief_amount;

    public ?array $tiers;

    public array $rules = [
        'relief_amount' => 'required|numeric|min:0',
        'tiers' => 'required|array',
        'tiers.*.from' => 'required|numeric|min:0',
        'tiers.*.to' => 'required|numeric|min:0',
        'tiers.*.amount' => 'required|numeric|min:0|max:100',
    ];

    public const FIELD_REQUIRED = 'This field is required.';

    public const FIELD_MIN = 'The minimum amount should be 0.';

    public array $messages = [
        'tiers.*.from.required' => self::FIELD_REQUIRED,
        'tiers.*.to.required' => self::FIELD_REQUIRED,
        'tiers.*.amount.required' => self::FIELD_REQUIRED,
        'tiers.*.from.min' => self::FIELD_MIN,
        'tiers.*.to.min' => self::FIELD_MIN,
        'tiers.*.amount.min' => self::FIELD_MIN,
        'tiers.*.amount.max' => 'The maximum allowed amount is 100.',
    ];

    protected function new_tier(): array
    {
        return [
            'id' => null,
            'uuid' => (string) \Str::uuid(),
            'from' => '',
            'to' => '',
            'amount' => '',
        ];
    }

    public function mount()
    {
        $this->payeRule = PayeSalaryRule::query()->with('tiers')->firstOrNew();

        $this->relief_amount = $this->payeRule->relief_amount;

        $this->tiers = $this->payeRule->tiers->count() > 0
            ? $this->payeRule->tiers->map(fn (PayeSalaryRuleTier $tier) => [
                'id' => $tier->id,
                'uuid' => (string) \Str::uuid(),
                'from' => $tier->from,
                'to' => $tier->to,
                'amount' => $tier->amount,
            ])->toArray()
            : [$this->new_tier()];
    }

    public function render()
    {
        return view('livewire.payroll.edit-paye-salary-rule');
    }

    public function addTier()
    {
        $this->tiers[] = $this->new_tier();
    }

    public function removeTier(int $id): void
    {
        array_splice($this->tiers, $id, 1);
    }

    public function submit()
    {
        $this->validate();

        \DB::transaction(function () {
            $this->payeRule->relief_amount = $this->relief_amount;
            $this->payeRule->save();

            $added_tiers = [];
            foreach ($this->tiers as $tier_fields) {
                /** @var \App\Models\Payroll\PayeSalaryRuleTier */
                $tier = $tier_fields['id']
                    ? PayeSalaryRuleTier::query()->findOrFail($tier_fields['id'])
                    : new PayeSalaryRuleTier;
                $tier->paye_salary_rule_id = $this->payeRule->id;
                $tier->from = $tier_fields['from'];
                $tier->to = $tier_fields['to'];
                $tier->amount = $tier_fields['amount'];
                $tier->save();

                $added_tiers[] = $tier->id;
            }

            PayeSalaryRuleTier::query()->whereNotIn('id', $added_tiers)->delete();
        });

        return redirect()->route('payroll.settings.paye')->with('message.success', 'Record saved successfully');
    }
}
