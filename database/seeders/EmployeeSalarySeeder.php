<?php

namespace Database\Seeders;

use App\Models\EmployeeField;
use App\Models\Payroll\SalaryRule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSalarySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $employees = \App\Models\Employee::factory(10)->has(\App\Models\Salary::factory())->create();

        // ===========================================================================================
        // Earnings
        // ===========================================================================================
        $earning_1 = SalaryRule::create([
            'name' => 'Untaxable Housing Allowance',
            'type' => 'earning',
            'amount' => fake()->numberBetween(100_000, 500_000),
            'amount_type' => SalaryRule::AMOUNT_FIXED,
            'is_taxable' => false,
        ]);

        $earning_2 = SalaryRule::create([
            'name' => 'Taxable Housing Allowance',
            'type' => 'earning',
            'amount' => fake()->numberBetween(100_000, 500_000),
            'amount_type' => SalaryRule::AMOUNT_FIXED,
            'is_taxable' => true,
        ]);
        // \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

        // ===========================================================================================
        // Fixed Deductions
        // ===========================================================================================
        $deduction_1 = SalaryRule::create([
            'name' => 'Sacco Deduction (Fixed Gross)',
            'type' => 'deduction',
            'amount' => fake()->numberBetween(1_000, 9_000),
            'amount_type' => SalaryRule::AMOUNT_FIXED,
            'deducts_from' => SalaryRule::DEDUCTS_GROSS,
            'employer_amount' => fake()->numberBetween(0, 100_000),
        ]);

        $deduction_2 = SalaryRule::create([
            'name' => 'Sacco Deduction (Fixed Basic)',
            'type' => 'deduction',
            'amount' => fake()->numberBetween(1_000, 9_000),
            'amount_type' => SalaryRule::AMOUNT_FIXED,
            'deducts_from' => SalaryRule::DEDUCTS_BASIC,
            'employer_amount' => fake()->numberBetween(0, 100_000),
        ]);
        // \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

        // ===========================================================================================
        // Percentage Deductions
        // ===========================================================================================
        $deduction_3 = SalaryRule::create([
            'name' => 'Loan Deduction (Percentage Basic)',
            'type' => 'deduction',
            'amount' => fake()->numberBetween(1, 5),
            'amount_type' => SalaryRule::AMOUNT_PERCENTAGE,
            'deducts_from' => SalaryRule::DEDUCTS_BASIC,
            'employer_amount' => fake()->numberBetween(1, 5),
        ]);

        $deduction_4 = SalaryRule::create([
            'name' => 'Loan Deduction (Percentage Gross)',
            'type' => 'deduction',
            'amount' => fake()->numberBetween(1, 5),
            'amount_type' => SalaryRule::AMOUNT_PERCENTAGE,
            'deducts_from' => SalaryRule::DEDUCTS_GROSS,
            'employer_amount' => fake()->numberBetween(1, 5),
        ]);

        $deduction_5 = SalaryRule::create([
            'name' => 'Loan Deduction (Percentage Basic + Cap)',
            'type' => 'deduction',
            'amount' => 90,
            'amount_type' => SalaryRule::AMOUNT_PERCENTAGE,
            'deducts_from' => SalaryRule::DEDUCTS_GROSS,
            'cap_limit' => 1_000,
            'employer_amount' => fake()->numberBetween(1, 5),
        ]);
        // \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

        $rules = [
            $earning_1, $earning_2, $deduction_1, $deduction_2, $deduction_3, $deduction_4, $deduction_5,
        ];

        foreach ($employees as $employee) {
            foreach ($rules as $rule) {
                EmployeeField::query()
                    ->create([
                        'title' => $rule->name,
                        'description' => $rule->name,
                        'type' => $rule->type,
                        'employee_id' => $employee->id,
                        'name' => $rule->name,
                        'amount_type' => $rule->amount_type,
                        'deducts_or_adds_from' => $rule->deducts_from,
                        'amount' => $rule->amount,
                        'salary_rule_id' => $rule->id,
                    ]);
            }
        }
    }
}
