<?php

namespace Database\Factories;

use App\Models\Bank;
use App\Models\BankBranch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BankBranch>
 */
class BankBranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = BankBranch::class;

    public function definition(): array
    {
        return [
            'branch_name' => $this->faker->streetName,
            'bank_id' => Bank::factory(),
        ];
    }
}
