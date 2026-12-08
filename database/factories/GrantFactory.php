<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\BankAccount;
use App\Models\Donor;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Grant>
 */
class GrantFactory extends Factory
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
            'donor_id' => Donor::factory(),
            'project_id' => Project::factory(),
            'date' => $this->faker->dateTimeThisYear(),
            'amount' => $this->faker->randomFloat(2, 1000, 100000),
            'account_id' => Account::inRandomOrder()->value('id'),
            'bank_account_id' => BankAccount::factory(),
            'notes' => $this->faker->sentence(),
        ];
    }
}
