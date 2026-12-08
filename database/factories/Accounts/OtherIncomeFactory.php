<?php

namespace Database\Factories\Accounts;

use App\Models\Account;
use App\Models\BankAccount;
use App\Models\Donor;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Accounts\OtherIncome>
 */
class OtherIncomeFactory extends Factory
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
            'amount' => $this->faker->randomFloat(2, 1000, 50000),
            'account_id' => Account::inRandomOrder()->value('id'),  // Use existing account IDs
            'bank_account_id' => BankAccount::factory(),
            'title' => $this->faker->words(3, true),
            'notes' => $this->faker->sentence(),
        ];
    }
}
