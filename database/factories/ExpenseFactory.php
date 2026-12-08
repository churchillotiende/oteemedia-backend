<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Proposals\Proposal;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_number' => strtoupper(Str::random(10)),
            'reference_type' => $this->faker->randomElement(['Invoice', 'Bill', 'Receipt']),
            'document_reference_number' => strtoupper(Str::random(8)),
            'date' => $this->faker->dateTimeThisYear(),
            'supplier_id' => Supplier::factory(),
            'project_id' => Project::factory(),
            'proposal_id' => Proposal::factory(),
            'amount' => $this->faker->randomFloat(2, 100, 10000),
            'due_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'notes' => $this->faker->sentence(),
            'user_id' => User::factory(),
            'document_id' => $this->faker->numberBetween(1, 100), // Replace with real document IDs if needed
            'referenceable_id' => null, // Can be set dynamically when seeding
            'referenceable_type' => null, // Can be set dynamically when seeding
            'title' => $this->faker->words(3, true),
        ];
    }
}
