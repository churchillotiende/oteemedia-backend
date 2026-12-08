<?php

namespace Database\Seeders\Payroll;

use App\Models\Payroll\NhifSalaryRule;
use App\Models\Payroll\NhifSalaryRuleTier;
use Illuminate\Database\Seeder;

class NhifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rule = NhifSalaryRule::query()
            ->updateOrCreate([
                'relief_amount' => 15,
            ]);

        $rule->tiers()->saveMany([
            new NhifSalaryRuleTier(['from' => 0, 'to' => 6_000, 'amount' => 150]),
            new NhifSalaryRuleTier(['from' => 6_000, 'to' => 8_000, 'amount' => 300]),
            new NhifSalaryRuleTier(['from' => 8_000, 'to' => 12_000, 'amount' => 400]),
            new NhifSalaryRuleTier(['from' => 12_000, 'to' => 15_000, 'amount' => 500]),
            new NhifSalaryRuleTier(['from' => 15_000, 'to' => 20_000, 'amount' => 600]),
            new NhifSalaryRuleTier(['from' => 20_000, 'to' => 25_000, 'amount' => 750]),
            new NhifSalaryRuleTier(['from' => 25_000, 'to' => 30_000, 'amount' => 850]),
            new NhifSalaryRuleTier(['from' => 30_000, 'to' => 35_000, 'amount' => 900]),
            new NhifSalaryRuleTier(['from' => 35_000, 'to' => 40_000, 'amount' => 950]),
            new NhifSalaryRuleTier(['from' => 40_000, 'to' => 45_000, 'amount' => 1000]),
            new NhifSalaryRuleTier(['from' => 45_000, 'to' => 50_000, 'amount' => 1100]),
            new NhifSalaryRuleTier(['from' => 50_000, 'to' => 60_000, 'amount' => 1200]),
            new NhifSalaryRuleTier(['from' => 60_000, 'to' => 70_000, 'amount' => 1300]),
            new NhifSalaryRuleTier(['from' => 70_000, 'to' => 80_000, 'amount' => 1400]),
            new NhifSalaryRuleTier(['from' => 80_000, 'to' => 90_000, 'amount' => 1500]),
            new NhifSalaryRuleTier(['from' => 90_000, 'to' => 100_000, 'amount' => 1600]),
            new NhifSalaryRuleTier(['from' => 100_000, 'to' => 1_000_000_000, 'amount' => 1700]),
        ]);
    }
}
