<?php

namespace Database\Factories\Payroll;

use App\Models\Payroll\SalaryStructure;
use App\Models\Payroll\SalaryStructureAmount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payroll\SalaryStructureAmount>
 */
class SalaryStructureAmountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'salary_structure_id' => SalaryStructure::inRandomOrder()->first()->id,
            'name' => fake()->word(),
            'type' => fake()->randomElement([SalaryStructureAmount::TYPE_EARNING, SalaryStructureAmount::TYPE_DEDUCTION]),
            'amount' => fake()->randomNumber(),
            'is_taxable' => fake()->boolean(),
        ];
    }
}
