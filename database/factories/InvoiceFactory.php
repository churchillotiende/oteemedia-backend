<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => rand(1, 100),
            'reference_number' => 'INV0'.rand(4, 150),
            'invoice_date' => now(),
            'due_date' => now(),
            'tax' => 16,
            'currency' => 'KSH',
            'exchange_rate' => 1,
            'title' => fake()->text(),

            'subtotal' => rand(500000, 6000000),
            'tax_amount' => rand(50000, 600000),
            'total' => rand(500000, 6000000),

            'bank_account_id' => rand(1, 5),
            'credit_period' => 'testing',
            'terms' => 'testing',
            'generated_by' => rand(1, 50),
            'status' => 'pending',
        ];
    }
}
