<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Payroll\SalaryRule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payroll\SalaryRule>
 */
class EmployeeFieldFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->word(),
            'description' => fake()->word(),
            'type' => fake()->randomElement(['earning', 'deduction']),
            'employee_id' => Employee::inRandomOrder()->first()->id,
            'name' => fake()->word(),
            'amount_type' => $type = fake()->randomElement(['percentage', 'fixed']),
            'deducts_or_adds_from' => $type = fake()->randomElement(['gross', 'basic']),
            'amount' => fake()->numberBetween(1, $type == 'percentage' ? 100 : 99_999),
            'salary_rule_id' => SalaryRule::inRandomOrder()->first()->id,
        ];
    }
}
