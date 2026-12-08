<?php

namespace Database\Factories\Proposals;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proposals\ProposalTemplateSubSection>
 */
class ProposalTemplateSubSectionFactory extends Factory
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
            'description' => fake()->sentences(asText: true),
        ];
    }
}
