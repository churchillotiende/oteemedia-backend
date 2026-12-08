<?php

namespace Database\Factories\Payroll;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payroll\SalaryStructure>
 */
class SalaryStructureFactory extends Factory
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
            'description' => fake()->sentence(),
            'has_paye' => fake()->boolean(),
            'has_nssf' => fake()->boolean(),
            'has_nhif' => fake()->boolean(),
        ];
    }
}
