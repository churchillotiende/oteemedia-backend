<?php

namespace Database\Factories\Proposals;

use App\Models\Partner;
use App\Models\Proposals\ProposalTemplate;
use App\Models\Shared\ThematicArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proposals\Proposal>
 */
class ProposalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, asText: true),
            'partner_id' => Partner::inRandomOrder()->first()->id,
            'proposal_template_id' => ProposalTemplate::inRandomOrder()->first()->id,
            'thematic_area_id' => ThematicArea::inRandomOrder()->first()->id,
            'budget' => fake()->numberBetween(1_000, 9_999_999),
        ];
    }
}
