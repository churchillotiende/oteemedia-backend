<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Salary>
 */
class SalaryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'basic_salary' => fake()->numberBetween(10_000, 999_999),
            'deduct_nssf' => fake()->randomElement([null, now()]),
            'deduct_nhif' => fake()->randomElement([null, now()]),
            'deduct_payee' => fake()->randomElement([null, now()]),
            'created_by' => User::inRandomOrder()->first()->id,
        ];
    }
}
