<?php

namespace Database\Factories\Procurement;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Procurement\Imprest>
 */
class ImprestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'requested_by' => User::factory(),
            'reference_no' => 'IMP'.strtoupper(Str::random(3)),
            'user_id' => User::factory(),
            'date' => $this->faker->dateTimeThisYear(),
            'expected_delivery_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'notes' => $this->faker->sentence(),
            'total' => $this->faker->randomFloat(2, 100, 10000),
            'approved_by_procurement' => $this->faker->boolean(),
            'approved_by_accounts' => $this->faker->boolean(),
            'approved_by_directors' => $this->faker->boolean(),
            'priority' => 'low',
        ];
    }
}
