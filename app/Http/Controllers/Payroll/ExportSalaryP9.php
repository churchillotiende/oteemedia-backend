<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\GeneralSetting;
use App\Models\Payroll\SalaryPayroll;
use App\Models\Payroll\SalaryPayslip;
use App\Services\Shared\BrowsershotConfigService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

use function Spatie\LaravelPdf\Support\pdf;

class ExportSalaryP9 extends Controller
{
    public function __invoke(Employee $employee, int $year)
    {
        $employee->load('statutory');

        $payrolls = SalaryPayroll::query()
            ->with(['payslips' => fn (HasMany $q) => $q->where('employee_id', $employee->id)->latest('id')])
            ->where('year', $year)
            ->orderBy('month')
            ->get();

        $payslips = [];
        $payrolls->each(function (SalaryPayroll $payroll) use (&$payslips) {
            $payroll->payslips->each(function (SalaryPayslip $payslip) use (&$payslips, $payroll) {
                $payslips[] = [
                    'month' => $payroll->month_string,
                    'basic_salary' => number_format($payslip->basic_salary, 2),
                    'benefits_non_cash' => number_format(0, 2),
                    'value_of_quarters' => number_format(0, 2),
                    'total_gross_pay' => number_format($payslip->gross_salary, 2),
                    'defined_contribution_e1' => number_format(0, 2),
                    'defined_contribution_e2' => number_format(0, 2),
                    'defined_contribution_e3' => number_format(0, 2),
                    'owner_occupied_interest' => number_format(0, 2),
                    'retirement_contribution' => number_format(0, 2),
                    'chargable_pay' => number_format($payslip->taxable_salary, 2),
                    'tax_charged' => number_format($payslip->gross_income_tax, 2),
                    'personal_relief' => number_format($payslip->personal_relief, 2),
                    'insurance_relief' => number_format($payslip->insurance_relief, 2),
                    'paye' => number_format($payslip->net_income_tax, 2),
                ];
            });
        });

        $sums = SalaryPayslip::query()
            ->selectRaw(
                'SUM(basic_salary) as basic_salary_sum,
                SUM(gross_salary) as gross_salary_sum,
                SUM(taxable_salary) as taxable_salary_sum,
                SUM(gross_income_tax) as gross_income_tax_sum,
                SUM(personal_relief) as personal_relief_sum,
                SUM(insurance_relief) as insurance_relief_sum,
                SUM(net_income_tax) as net_income_tax_sum'
            )
            ->where('employee_id', $employee->id)
            ->whereHas('payroll', function (Builder $q) use ($year) {
                $q->where('year', $year);
            })
            ->orderBy('id')
            ->first();

        $sums = [
            'basic_salary' => number_format($sums['basic_salary_sum'], 2),
            'benefits_non_cash' => number_format(0, 2),
            'value_of_quarters' => number_format(0, 2),
            'total_gross_pay' => number_format($sums['gross_salary_sum'], 2),
            'defined_contribution_e1' => number_format(0, 2),
            'defined_contribution_e2' => number_format(0, 2),
            'defined_contribution_e3' => number_format(0, 2),
            'owner_occupied_interest' => number_format(0, 2),
            'retirement_contribution' => number_format(0, 2),
            'chargable_pay' => number_format($sums['taxable_salary_sum'], 2),
            'tax_charged' => number_format($sums['gross_income_tax_sum'], 2),
            'personal_relief' => number_format($sums['personal_relief_sum'], 2),
            'insurance_relief' => number_format($sums['insurance_relief_sum'], 2),
            'paye' => number_format($sums['net_income_tax_sum'], 2),
        ];

        $company = GeneralSetting::query()
            ->latest('id')
            ->first();

        $data = compact('payslips', 'sums', 'employee', 'year', 'company');

        return pdf()
            ->view('pdf.payroll.p9', $data)
            ->withBrowsershot((new BrowsershotConfigService)())
            ->format('a3')
            ->landscape()
            ->name("P9-{$employee->id}-{$year}.pdf");
    }
}
