<?php

namespace Database\Factories;

use App\Models\ProjectTimeEntry;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**s
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TimeEntry>
 */
class TimeEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::query()
                ->whereIn('email', ['employee1@oteelabs.co.ke', 'employee2@oteelabs.co.ke'])
                ->inRandomOrder()
                ->first()->id,
            'start_time' => $start_time = fake()->dateTimeThisMonth(),
        ];
    }

    public function withProjectTimeEntry(): static
    {
        return $this->afterCreating(function (TimeEntry $timeEntry) {
            ProjectTimeEntry::factory()->create(['time_entry_id' => $timeEntry->id]);
        });
    }
}
