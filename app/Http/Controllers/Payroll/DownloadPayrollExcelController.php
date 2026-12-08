<?php

namespace App\Http\Controllers\Payroll;

use App\Exports\SalaryPayrollExport;
use App\Http\Controllers\Controller;

class DownloadPayrollExcelController extends Controller
{
    public function __invoke(int $salary_payroll_id)
    {
        $time = now()->format('HIs');

        return (new SalaryPayrollExport($salary_payroll_id))->download("payroll #{$salary_payroll_id} - {$time}.xlsx");
    }
}
