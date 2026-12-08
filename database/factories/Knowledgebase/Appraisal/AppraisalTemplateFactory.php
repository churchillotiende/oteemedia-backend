<?php

namespace Database\Factories\Knowledgebase\Appraisal;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AppraisalTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject' => fake()->words(3, asText: true),
            'description' => fake()->sentences(asText: true),
            'desired_deadline' => fake()->date('Y-m-d'),
            'employee_id' => Employee::factory()->create()->id,
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}
