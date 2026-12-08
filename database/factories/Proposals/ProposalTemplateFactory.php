<?php

namespace Database\Factories\Proposals;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proposals\ProposalTemplate>
 */
class ProposalTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(asText: true),
            'description' => fake()->sentences(asText: true),
            'start_date' => $start_date = fake()->date(),
            'end_date' => fake()->dateTimeBetween($start_date, 'now'),
            'budget' => fake()->numberBetween(1_000, 9_999_999),
        ];
    }
}
