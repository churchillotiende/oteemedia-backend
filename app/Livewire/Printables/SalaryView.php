<?php

namespace App\Livewire\Printables;

use App\Models\PayrollData;
use Livewire\Component;

class SalaryView extends Component
{
    // public $department;
    public $activeTab = 'tab1';

    public $email;

    public $staff;

    public $currency_converter;

    public $basic;

    public $converted_amount;

    public $nhif_amount;

    public $nssf_amount;

    public $convertedAmount;

    public $to_currency;

    public $from_currency;

    public $amount;

    public $salary;

    public ?array $fields;

    public ?array $emails;

    public function mount($id)
    {

        $this->salary = PayrollData::findOrFail($id);
        $this->email = $this->salary->employee->email;
    }

    public function render()
    {

        try {

            return view(
                'livewire.printables.salary-view',
                [
                    'salary' => $this->salary,
                    'staff' => $this->staff,
                ]
            );

            // Set the converted amount property
        } catch (\Exception $e) {
            // Handle the exception, e.g., log it or display an error message
            // For debugging purposes, you can also output the exception message
            echo $e->getMessage();
        }
    }
}
