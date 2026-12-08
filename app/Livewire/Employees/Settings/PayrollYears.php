<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\PayrollYear;
use Livewire\Component;

class PayrollYears extends Component
{
    public function render()
    {
        $payroll_years = PayrollYear::query()
            ->get();

        return view('livewire.employees.settings.payroll-years', compact('payroll_years'));
    }
}
