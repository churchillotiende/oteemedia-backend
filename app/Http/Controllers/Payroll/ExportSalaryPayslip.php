<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\Payroll\SalaryPayslip;
use App\Models\Payroll\SalaryPayslipAmount;
use App\Models\Payroll\SalaryStructureAmount;
use App\Services\Shared\BrowsershotConfigService;

use function Spatie\LaravelPdf\Support\pdf;

class ExportSalaryPayslip extends Controller
{
    public function __invoke(SalaryPayslip $payslip)
    {
        $payslip->load('employee', 'payroll', 'amountsTaxable', 'amountsUntaxable');

        $amountsTaxable = [];
        $payslip->amountsTaxable->each(function (SalaryPayslipAmount $payslip_amount) use (&$amountsTaxable) {
            $amount = floatval($payslip_amount->amount);
            $amount = $payslip_amount->type == SalaryStructureAmount::TYPE_EARNING
                ? $amount
                : $amount * -1;

            $amountsTaxable[$payslip_amount->name] = number_format($amount, 2);
        });

        $amountsUntaxable = [];
        $payslip->amountsUntaxable->map(function (SalaryPayslipAmount $payslip_amount) use (&$amountsUntaxable) {
            $amount = floatval($payslip_amount->amount);
            $amount = $payslip_amount->type == SalaryStructureAmount::TYPE_EARNING
                ? $amount
                : $amount * -1;

            $amountsUntaxable[$payslip_amount->name] = number_format($amount, 2);
        });

        $data = [
            'printed_at' => now()->format('d/m/Y'),

            'payroll_record_no' => $payslip->payroll->record_no_string,
            'payroll_batch_name' => $payslip->payroll->batch_name,
            'month' => $payslip->payroll->month_string,
            'year' => $payslip->payroll->year,

            'employee_name' => $payslip->employee->name,
            'employee_id' => $payslip->employee->employee_id ?? '-',
            'employee_national_id' => $payslip->employee->employee_national_id ?? '-',
            'employee_designation' => $payslip->employee->designation?->name ?? '-',

            'payslip_id' => $payslip->id,
            'payslip_details' => [
                ...$amountsTaxable,
                'Gross Pay' => number_format($payslip->gross_salary, 2),
                'NSSF' => '-'.number_format($payslip->nssf, 2),
                'Taxable Pay' => number_format($payslip->taxable_salary, 2),
                'Gross Income Tax' => '-'.number_format($payslip->gross_income_tax, 2),
                'Insurance Relief' => number_format($payslip->insurance_relief, 2),
                'Personal Relief' => number_format($payslip->personal_relief, 2),
                'Net Income Tax' => '-'.number_format($payslip->net_income_tax, 2),
                'NHIF' => '-'.number_format($payslip->nhif, 2),
                ...$amountsUntaxable,
                'Net Salary' => number_format($payslip->net_salary, 2),
            ],
        ];

        return pdf()
            ->view('pdf.payroll.payslip', $data)
            ->withBrowsershot((new BrowsershotConfigService)())
            ->format('a4')
            ->name("Payslip-{$payslip->id}.pdf");
    }
}
