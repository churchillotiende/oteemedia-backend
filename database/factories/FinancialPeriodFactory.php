<?php

namespace Database\Factories;

use App\Models\FinancialPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class FinancialPeriodFactory extends Factory
{
    protected $model = FinancialPeriod::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->unique()->word,
            'start' => $this->faker->dateTimeBetween('-2 years', '-1 year'),
            'end' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'status' => 'closed', // Default to 'closed' to avoid triggering the validation error
            'notes' => $this->faker->sentence,
        ];
    }

    /**
     * State to set the period as 'open' with the current year's dates.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function openForCurrentYear()
    {
        return $this->state(function (array $attributes) {
            $currentYear = Carbon::now()->year;

            return [
                'start' => Carbon::create($currentYear, 1, 1),
                'end' => Carbon::create($currentYear, 12, 31),
                'status' => 'open',
            ];
        });
    }
}
