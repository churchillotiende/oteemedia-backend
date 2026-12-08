<?php

namespace App\Livewire\Employees\Payroll;

use App\Mail\SendP9Form;
use App\Models\Employee;
use App\Models\PayrollData;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Mail;

class ViewP9Form extends Component
{
    public $activeTab = 'tab1';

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

    public ?array $fields;

    public ?array $emails;

    public $email;

    public $payroll_data;

    public $total_chargable_pay = 0;

    public $total_tax;

    public function mount($id)
    {

        $this->staff = Employee::findOrFail($id);
        $this->payroll_data = PayrollData::where('employee_id', $id)
            ->orderBy('month', 'desc')
            ->get();

        $this->email = $this->staff->email;
    }

    public function render()
    {

        // if ($this->payroll_data->isEmpty()) {
        foreach ($this->payroll_data as $data) {
            $this->total_chargable_pay = $this->total_chargable_pay + (float) $data->taxable_pay;
            $this->total_tax = $this->total_tax + $data->payee_amount;
        }

        // }
        return view('livewire.employees.payroll.view-p9-form', [
            'staff' => $this->staff,
            'payroll_data' => $this->payroll_data,
            'total_chargable_pay' => $this->total_chargable_pay,
            'total_tax' => $this->total_tax,
        ]);
    }

    public function printEmployeeP9Form()
    {
        $pdfContent = Pdf::loadView('livewire.printables.p9-form', [
            'payroll_data' => $this->payroll_data,
            'staff' => $this->staff,
            'total_chargable_pay' => $this->total_chargable_pay,
            'total_tax' => $this->total_tax,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'P9'.$this->staff->id.'.pdf'
        );
    }

    public function sendEmails()
    {
        $this->validate([
            'email' => 'required',
        ]);

        $streamedResponse = $this->printEmployeeP9Form();
        $pdfContent = $streamedResponse->getContent();

        Mail::to($this->email)->send(new SendP9Form($this->staff, $this->total_chargable_pay, $this->total_tax));

        return redirect()->route('p9', $this->staff->id)->with('Message', 'Sending P9 form in the background');
    }
}
