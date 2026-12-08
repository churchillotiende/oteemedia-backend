<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Employees\Settings\PositionLevel;
use App\Models\Employees\Settings\TypeOfEmployeement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobDetail>
 */
class JobDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type_of_employment_id' => TypeOfEmployeement::factory(),
            'employee_id' => Employee::query()->inRandomOrder()->first()->id,
            'job_title' => $this->faker->jobTitle,
            'position_level_id' => PositionLevel::factory(),
            'start_date' => $this->faker->date(),
            'supervisor_id' => Employee::query()->inRandomOrder()->first()->id,
            'end_date' => $this->faker->date(),
            'contract_details' => $this->faker->text,
        ];
    }
}
