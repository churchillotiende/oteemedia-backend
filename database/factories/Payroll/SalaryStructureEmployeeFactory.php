<?php

namespace Database\Factories\Payroll;

use App\Models\Employee;
use App\Models\Payroll\SalaryStructure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payroll\SalaryStructureEmployee>
 */
class SalaryStructureEmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'salary_structure_id' => SalaryStructure::inRandomOrder()->first()->id,
            'employee_id' => Employee::inRandomOrder()->first()->id,
        ];
    }
}
