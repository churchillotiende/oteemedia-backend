<?php

namespace Database\Factories;

use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FirstLevelApproval>
 */
class FirstLevelApprovalFactory extends Factory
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
            'employee_id' => \App\Models\Employee::inRandomOrder()->first()->id,
            'emp_id' => \App\Models\Employee::inRandomOrder()->first()->emp_id ?? \App\Models\Employee::factory()->create()->emp_id,
            'start_date' => fake()->date('Y-m-d'),
            'end_date' => fake()->date('Y-m-d'),
            'delegated_to' => fake()->name(),
            'status' => fake()->randomElement(['pending', 'forwarded', 'rejected']),
            'no_of_days' => fake()->numberBetween(1, 5),
            'leave_type' => LeaveType::inRandomOrder()->first()->name_of_leave_type,
            'leave_reason' => fake()->sentence(6),
            'leave_id' => \App\Models\Leave::inRandomOrder()->first()->id,

        ];
    }
}
