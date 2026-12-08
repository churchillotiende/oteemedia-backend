<?php

namespace Database\Factories;

use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Leave>
 */
class LeaveFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee' => fake()->name(),
            'leave_type' => LeaveType::inRandomOrder()->first()->name_of_leave_type ?? LeaveType::factory()->create()->name_of_leave_type,
            'status' => fake()->randomElement(['Pending', 'Approved', 'Denied']),
            'employee_id' => \App\Models\Employee::inRandomOrder()->first()->id ?? \App\Models\Employee::factory()->create()->id,
            'delegated_to' => fake()->name(),
            'comments' => fake()->sentence(2, true),
            'start_date' => fake()->date('Y-m-d'),
            'end_date' => fake()->date('Y-m-d'),
            'no_of_days' => fake()->numberBetween(1, 5),
            'emp_id' => \App\Models\Employee::inRandomOrder()->first()->emp_id ?? \App\Models\Employee::factory()->create()->emp_id,
            'number_of_days_remaining' => fake()->numberBetween(1, 5),

        ];
    }
}
