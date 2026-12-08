<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Travel>
 */
class TravelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'email' => $this->faker->safeEmail(),
            'staff' => $this->faker->name(),
            'programme' => $this->faker->word(),
            'project_id' => Project::factory(),
            'travel_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'country' => $this->faker->country(),
            'hotel_contact' => $this->faker->phoneNumber(),
            'visited_party' => $this->faker->name(),
            'hotel_name' => $this->faker->company(),
            'hotel_address' => $this->faker->address(),
            'approval_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'passport_number' => strtoupper($this->faker->bothify('??######')),
            'state' => $this->faker->state(),
            'phone' => $this->faker->phoneNumber(),
            'visited_party_phone' => $this->faker->phoneNumber(),
            'donor' => $this->faker->company(),
            'kin_name' => $this->faker->name(),
            'kin_relationship' => $this->faker->randomElement(['Parent', 'Sibling', 'Spouse', 'Friend']),
            'kin_contact' => $this->faker->phoneNumber(),
            'allergies' => $this->faker->randomElement(['Peanuts', 'Shellfish', 'None']),
            'dietary_needs' => $this->faker->randomElement(['Vegetarian', 'Vegan', 'Gluten-Free', 'None']),
            'medical_conditions' => $this->faker->randomElement(['Diabetes', 'Hypertension', 'None']),
            'blood_group' => $this->faker->randomElement(['A', 'B', 'AB', 'O']),
            'travel_purpose' => $this->faker->sentence(),
            'visited_again' => $this->faker->boolean(),
            'speak_local_language' => $this->faker->boolean(),
            'travel_refusal' => $this->faker->boolean(),
            'security_awareness' => $this->faker->boolean(),
            'country_experience' => $this->faker->randomElement(['Low', 'Moderate', 'High']),
            'nationality' => $this->faker->country(),
            'reference_no' => strtoupper(Str::random(10)),
        ];
    }
}
