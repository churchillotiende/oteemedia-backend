<?php

namespace Database\Factories\Shared;

use App\Models\Shared\Discussion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shared\DiscussionMessage>
 */
class DiscussionMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'discussion_id' => Discussion::inRandomOrder()->first()->id,
            'message' => fake()->sentence(),
        ];
    }
}
