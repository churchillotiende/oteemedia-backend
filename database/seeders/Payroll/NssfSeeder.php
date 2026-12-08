<?php

namespace Database\Seeders\Payroll;

use App\Models\Payroll\NssfSalaryRule;
use Illuminate\Database\Seeder;

class NssfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NssfSalaryRule::query()
            ->updateOrCreate([
                'tier_one_upper_limit' => 6000,
                'tier_one_employee_pc' => 6.0,
                'tier_one_employer_pc' => 6.0,
                'tier_two_employee_pc' => 6.0,
                'tier_two_employer_pc' => 6.0,
                'total_amount_cap' => 2160,
            ]);
    }
}
