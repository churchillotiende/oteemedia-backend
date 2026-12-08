<?php

namespace App\Http\Controllers\Payroll;

use App\Exports\SalaryPayrollP10Export;
use App\Http\Controllers\Controller;

class DownloadP10ExcelController extends Controller
{
    public function __invoke(int $salary_payroll_id)
    {
        $time = now()->format('HIs');

        return (new SalaryPayrollP10Export($salary_payroll_id))->download("p10s #{$salary_payroll_id} - {$time}.csv");
    }
}
