<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Employees\Settings\Gender;
use App\Models\Employees\Settings\MaritalStatus;
use App\Models\Salary;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // Ensure necessary data is created using factories
        if (Gender::count() === 0) {
            Gender::factory()->count(5)->create();
        }

        if (MaritalStatus::count() === 0) {
            MaritalStatus::factory()->count(5)->create();
        }

        if (Department::count() === 0) {
            Department::factory()->count(5)->create();
        }

        if (Designation::count() === 0) {
            Designation::factory()->count(5)->create();
        }

        return [
            'name' => fake()->name,
            'email' => fake()->unique(true)->safeEmail(),
            'birthDate' => fake()->date(),
            'employee_id' => null,
            'national_id' => fake()->randomNumber(),
            'company' => fake()->company,
            'phone' => fake()->randomNumber,
            'surname' => fake()->lastName,
            'gender_id' => Gender::inRandomOrder()->first()->id,
            'marital_status_id' => MaritalStatus::inRandomOrder()->first()->id,
            'department_id' => Department::inRandomOrder()->first()->id,
            'designation_id' => Designation::inRandomOrder()->first()->id,
            'deactivated_at' => fake()->optional()->dateTime(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Define the salary relationship.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withSalary()
    {
        return $this->afterCreating(function (Employee $employee) {
            $salary = Salary::factory()->create();
            $employee->salary()->associate($salary);
            $employee->save();
        });
    }
}
