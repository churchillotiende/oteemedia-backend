<?php

namespace Database\Factories;

use App\Enum\SupplierType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Supplier>
 */
class SupplierFactory extends Factory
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
            'vat_number' => 'VAT123',
            'is_tax_exempted' => rand(0, 1),
            'notes' => fake()->sentence(),
            'bank_id' => rand(1, 5),
            'bank_code' => fake()->suffix(),
            'account_name' => fake()->company(),
            'account_number' => fake()->bankAccountNumber(),
            'supplier_type' => fake()->randomElement(SupplierType::cases())->value,
        ];
    }
}
