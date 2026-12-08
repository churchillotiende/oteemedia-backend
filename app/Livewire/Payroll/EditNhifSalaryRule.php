<?php

namespace App\Livewire\Payroll;

use App\Models\Payroll\NhifSalaryRule;
use App\Models\Payroll\NhifSalaryRuleTier;
use Livewire\Component;

class EditNhifSalaryRule extends Component
{
    public ?NhifSalaryRule $nhifRule;

    public ?float $relief_amount;

    public ?array $tiers;

    public array $rules = [
        'relief_amount' => 'required|numeric|min:0|max:100',
        'tiers' => 'required|array',
        'tiers.*.from' => 'required|numeric|min:0',
        'tiers.*.to' => 'required|numeric|min:0',
        'tiers.*.amount' => 'required|numeric|min:0',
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
        $this->nhifRule = NhifSalaryRule::query()->with('tiers')->firstOrNew();

        $this->relief_amount = $this->nhifRule->relief_amount;

        $this->tiers = $this->nhifRule->tiers->count() > 0
            ? $this->nhifRule->tiers->map(fn (NhifSalaryRuleTier $tier) => [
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
        return view('livewire.payroll.edit-nhif-salary-rule');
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
            $this->nhifRule->relief_amount = $this->relief_amount;
            $this->nhifRule->save();

            $added_tiers = [];
            foreach ($this->tiers as $tier_fields) {
                /** @var \App\Models\Payroll\NhifSalaryRuleTier */
                $tier = $tier_fields['id']
                    ? NhifSalaryRuleTier::query()->findOrFail($tier_fields['id'])
                    : new NhifSalaryRuleTier;
                $tier->nhif_salary_rule_id = $this->nhifRule->id;
                $tier->from = $tier_fields['from'];
                $tier->to = $tier_fields['to'];
                $tier->amount = $tier_fields['amount'];
                $tier->save();

                $added_tiers[] = $tier->id;
            }

            NhifSalaryRuleTier::query()->whereNotIn('id', $added_tiers)->delete();
        });

        return redirect()->route('payroll.settings.nhif')->with('message.success', 'Record saved successfully');
    }
}
