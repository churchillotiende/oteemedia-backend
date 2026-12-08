<?php

namespace Database\Factories\Shared;

use App\Models\Shared\IdAutoGeneration;
use Illuminate\Database\Eloquent\Factories\Factory;

class IdAutoGenerationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = IdAutoGeneration::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'prefix' => $this->faker->word,
            'digit' => $this->faker->randomDigitNotNull,
            'start_from' => $this->faker->randomNumber(),
            'deactivated' => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),

        ];
    }
}
