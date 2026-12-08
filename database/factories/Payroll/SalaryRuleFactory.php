<?php

namespace Database\Factories\Payroll;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payroll\SalaryRule>
 */
class SalaryRuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'type' => fake()->randomElement(['earning', 'deduction']),
            'amount_type' => $type = fake()->randomElement(['percentage', 'fixed']),
            'amount' => fake()->numberBetween(1, $type == 'percentage' ? 100 : 99_999),
            'is_taxable' => fake()->boolean(),
            'deducts_from' => $type = fake()->randomElement(['gross', 'basic']),
        ];
    }
}
