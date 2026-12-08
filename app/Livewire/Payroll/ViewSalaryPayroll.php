<?php

namespace App\Livewire\Payroll;

use App\Models\Payroll\SalaryPayroll;
use Livewire\Component;

class ViewSalaryPayroll extends Component
{
    public ?SalaryPayroll $salary_payroll;

    public string $month;

    public int $year;

    public function mount(SalaryPayroll $salary_payroll)
    {
        $salary_payroll->load('payslips.employee');
        $this->salary_payroll = $salary_payroll;
        $this->month = $salary_payroll->month_string;
        $this->year = $salary_payroll->year;
    }

    public function render()
    {
        return view('livewire.payroll.view-salary-payroll');
    }
}
