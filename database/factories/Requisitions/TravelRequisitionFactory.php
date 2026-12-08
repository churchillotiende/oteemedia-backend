<?php

namespace Database\Factories\Requisitions;

use App\Models\Travel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Requisitions\TravelRequisition>
 */
class TravelRequisitionFactory extends Factory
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
            'destination' => $this->faker->city(),
            'departure_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'return_date' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'return_time' => $this->faker->time(),
            'flight_number' => strtoupper($this->faker->bothify('??####')),
            'hotel_name' => $this->faker->company(),
            'hotel_address' => $this->faker->address(),
            'hotel_contact_person' => $this->faker->name(),
            'hotel_phone_number' => $this->faker->phoneNumber(),
            'hotel_email' => $this->faker->safeEmail(),
            'user_id' => User::factory(),
            'country_id' => $this->faker->numberBetween(1, 250),  // assuming country_id is a foreign key referencing countries
            'amount' => $this->faker->randomFloat(2, 100, 10000),
            'total' => $this->faker->randomFloat(2, 500, 20000),
            'note' => $this->faker->sentence(),
            'travel_duration' => $this->faker->numberBetween(1, 30),
            'travel_id' => Travel::factory(),
            'city' => $this->faker->city(),
        ];
    }
}
