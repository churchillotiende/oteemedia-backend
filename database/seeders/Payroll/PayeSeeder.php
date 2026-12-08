<?php

namespace Database\Seeders\Payroll;

use App\Models\Payroll\PayeSalaryRule;
use App\Models\Payroll\PayeSalaryRuleTier;
use Illuminate\Database\Seeder;

class PayeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rule = PayeSalaryRule::query()
            ->updateOrCreate([
                'relief_amount' => 2400,
            ]);

        $rule->tiers()->saveMany([
            new PayeSalaryRuleTier(['from' => 0, 'to' => 24_000, 'amount' => 10]),
            new PayeSalaryRuleTier(['from' => 24_000, 'to' => 32_333, 'amount' => 25]),
            new PayeSalaryRuleTier(['from' => 32_333, 'to' => 500_000, 'amount' => 30]),
            new PayeSalaryRuleTier(['from' => 500_000, 'to' => 800_000, 'amount' => 32.5]),
            new PayeSalaryRuleTier(['from' => 800_000, 'to' => 1_000_000_000, 'amount' => 35]),
        ]);
    }
}
