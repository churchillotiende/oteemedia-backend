<?php

namespace Database\Factories\Knowledgebase\Appraisal;

use App\Models\Employee;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AppraisalFactory extends Factory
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
            'appraisal_template_id' => AppraisalTemplate::factory()->create()->id,
            'deactivated_at' => fake()->date('Y-m-d'),
            'employee_id' => Employee::factory()->create()->id,
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}
