<?php

namespace Database\Factories\Proposals;

use App\Models\Proposals\ProposalTemplateFieldType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proposals\ProposalTemplateField>
 */
class ProposalTemplateFieldFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(asText: true),
            'description' => fake()->sentence(),
            'type' => fake()->randomElement(ProposalTemplateFieldType::toArray()),
        ];
    }
}
