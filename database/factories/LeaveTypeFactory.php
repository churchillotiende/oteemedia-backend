<?php

namespace Database\Factories;

use App\Models\LeavePeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaveType>
 */
class LeaveTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_of_leave_type' => fake()->words(asText: true),
            'code' => fake()->words(asText: true),
            'maximum_carry_over' => fake()->numberBetween(1, 90),
            'maximum_consecutive_days_taken' => fake()->numberBetween(1, 90),
            'days_earned_per_month' => fake()->numberBetween(1, 90),
            'notes' => fake()->sentences(asText: true),
            'treat_holidays_as_leaves' => fake()->date('Y-m-d'),
            'allow_multiple_entitlements_for_the_same_period' => fake()->date('Y-m-d'),
            'before_start_date' => fake()->date('Y-m-d'),
            'leave_period_id' => LeavePeriod::inRandomOrder()->first()->id ?? LeavePeriod::factory()->create()->id,
        ];
    }
}
