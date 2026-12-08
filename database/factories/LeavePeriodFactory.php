<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeavePeriod>
 */
class LeavePeriodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'leave_period_name' => fake()->words(3, asText: true),
            'leave_period_start_date' => fake()->date('Y-m-d'),
            'leave_period_end_date' => fake()->date('Y-m-d'),
            'leave_period_status' => fake()->randomElement(['Not Closed', 'Closed']),
        ];
    }
}
