<?php

namespace Database\Factories;

use App\Enum\Priority;
use App\Enum\Status;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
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
            'priority' => fake()->randomElement(Priority::cases())->value,
            'status' => fake()->randomElement(Status::cases())->value,
            'start_date' => $start_date = fake()->date(),
            'end_date' => fake()->dateTimeBetween($start_date, '+200 days'),
            'project_id' => Project::query()->inRandomOrder()->first()->id,
        ];
    }
}
