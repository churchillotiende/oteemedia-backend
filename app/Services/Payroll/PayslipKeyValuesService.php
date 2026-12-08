<?php

namespace App\Services\Payroll;

use App\Models\Payroll\SalaryPayslipKeyValue;

class PayslipKeyValuesService
{
    public int $index_no = 0;

    public function __construct(
        protected readonly int $salary_payroll_id,
        protected readonly int $salary_payslip_id,
        protected readonly int $employee_id,
        protected readonly float $basic_salary
    ) {}

    public function save(int $idx, string $key, float $amount, string $type): int
    {
        $key = strtolower($key);

        return SalaryPayslipKeyValue::query()
            ->updateOrCreate([
                'salary_payroll_id' => $this->salary_payroll_id,
                'salary_payslip_id' => $this->salary_payslip_id,
                'employee_id' => $this->employee_id,
                'key' => $key,
            ], [
                'index_no' => $idx,
                'amount' => $amount,
                'type' => $type,
            ])->id;
    }

    public function earning(string $key, float $amount): int
    {
        return $this->save(++$this->index_no, $key, $amount, 'earning');
    }

    public function deduction(string $key, float $amount): int
    {
        return $this->save(++$this->index_no, $key, $amount, 'deduction');
    }
}
