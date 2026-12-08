<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'contact_person' => fake()->name(),
            'phone_number' => fake()->phoneNumber(),
            'email' => fake()->email(),
            'country_id' => rand(1, 20),
            'address' => fake()->address(),
            'tax_id' => 'TAX123',
            'is_tax_exempted' => rand(0, 1),
            'opening_balance' => rand(15000, 100000),
            'opening_balance_date' => '2023-01-01',
            'notes' => fake()->sentence(),
        ];
    }
}
