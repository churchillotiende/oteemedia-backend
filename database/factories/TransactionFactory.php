<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_number' => fake()->company(),
            'account_id' => rand(1, 13),
            'transaction_category_id' => rand(1, 13),
            'debit' => rand(1000, 4500000),
            'credit' => rand(1000, 4500000),
            'transaction_date' => now(),
            'transaction_type' => 'TAX123',
            'transaction_reference' => rand(1, 300),
            'user_id' => 1,
            'note' => fake()->sentence(),
        ];
    }
}
