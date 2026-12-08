<?php

namespace App\Exports;

use App\Models\Employee;
use App\Models\Payroll\SalaryPayslipKeyValue;
use App\Models\Payroll\SalaryRule;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalaryPayrollExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    use Exportable;

    public array $headers;

    public function __construct(public int $payroll_id)
    {
        $headers = [];
        $key_values = SalaryPayslipKeyValue::query()
            ->where('salary_payroll_id', $this->payroll_id)
            ->get();

        foreach ($key_values as $key_value) {
            if (! in_array($key_value->key, $headers)) {
                $headers[] = $key_value->key;
            }
        }

        $this->headers = $headers;
    }

    public function headings(): array
    {
        $headers = ['employee', ...$this->headers];

        $customHeaders = [];
        foreach ($headers as $header) {
            $customHeaders[] = ucfirst($header);
        }

        return $customHeaders;
    }

    public function collection()
    {
        $headers = $this->headers;

        $key_values = SalaryPayslipKeyValue::query()
            ->where('salary_payroll_id', $this->payroll_id)
            ->get();

        $results = [];
        foreach (Employee::all() as $employee) {
            $result = [];
            $result['employee'] = $employee->name;

            foreach ($headers as $header) {
                $key_value = $key_values
                    ->filter(fn (SalaryPayslipKeyValue $v) => $v->employee_id == $employee->id)
                    ->first(fn (SalaryPayslipKeyValue $v) => $v->key == $header);

                $amount = floatval($key_value ? $key_value->amount : 0);
                if ($key_value?->type === SalaryRule::TYPE_DEDUCTION) {
                    $amount *= -1;
                }
                $result[$header] = $amount;
            }

            $results[] = $result;
        }

        return collect($results);
    }
}
