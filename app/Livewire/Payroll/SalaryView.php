<?php

namespace App\Livewire\Payroll;

use App\Mail\SendPayslip;
use App\Models\LogoSetting;
use App\Models\PayrollData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Mail;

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

    public $print_logo;

    public $app_logo;

    public $existing_app_logo;

    public $existing_print_logo;

    public $saved_print_logo;

    public $saved_app_logo;

    public function mount($id)
    {

        $this->salary = PayrollData::findOrFail($id);
        $this->email = $this->salary->employee->email;

        $this->existing_print_logo = LogoSetting::where('name', 'Print Logo')->first();
        $this->existing_app_logo = LogoSetting::where('name', 'App Logo')->first();
        if (isset($this->existing_print_logo)) {
            $this->saved_print_logo = Storage::url($this->existing_print_logo->image_url);
        }
        if (isset($this->existing_app_logo)) {
            $this->saved_app_logo = Storage::url($this->existing_app_logo->image_url);
        }
    }

    public function render()
    {

        try {

            return view(
                'livewire.payroll.salary-view',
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

    //     public function render()
    // {
    //     try {
    //         $amount = $this->basic;

    //         // Get the exchange rates from $currency_converter
    //         $exchangeRates = $this->currency_converter->pluck('rate', 'currency_code');

    //         // Check if the destination currency is USD
    //         if ($this->currency_converter->currency_to == "USD") {
    //             // Convert from KES to USD
    //             $convertedAmount = $amount / $exchangeRates['KES'];
    //         } else {
    //             // Convert from KES to another currency (if needed)
    //             // You can add more conditions based on your requirements
    //             $convertedAmount = $amount / $exchangeRates['KES'];
    //         }

    //         // Debugging information
    //         dd("The converted amount is " . number_format($convertedAmount, 2));

    //         // Continue with rendering logic or return a view
    //         return view('livewire.payroll.salary-view', ['staff' => $this->staff, 'currency_converter' => $this->currency_converter]);
    //     } catch (\Exception $e) {
    //         // Handle the exception, e.g., log it or display an error message
    //         // For debugging purposes, you can also output the exception message
    //         dd($e->getMessage());
    //     }
    // }

    public function convert()
    {
        try {
            // Debugging information
            // dd([
            //     'amount' => $this->amount,
            //     'fromCurrency' => $this->from_currency,
            //     'toCurrency' => $this->to_currency,
            // ]);

            // Make API call to get the exchange rate
            $response = Http::withoutVerifying()->get('https://api.exchangerate-api.com/v4/latest/USD');
            $exchangeRates = $response->json()['rates'];

            // Perform currency conversion
            $this->convertedAmount = $this->amount * ($exchangeRates[$this->to_currency] / $exchangeRates[$this->from_currency]);
            // dd('The converted amount is'.$this->convertedAmount);

            // Set the converted amount property
            $this->convertedAmount = number_format($this->convertedAmount, 2);
        } catch (\Exception $e) {
            // Handle the exception, e.g., log it or display an error message
            // For debugging purposes, you can also output the exception message
            echo $e->getMessage();
        }
    }

    public function printEmployeeSalary($id)
    {
        $pdfContent = Pdf::loadView('livewire.printables.salary-view', [
            'salary' => $this->salary,
            'saved_print_logo' => $this->saved_print_logo,
            'print_logo' => $this->print_logo,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Salary'.$this->salary->id.'.pdf'
        );
    }

    public function sendEmails()
    {
        $this->validate([
            'email' => 'required|string',
        ]);

        Mail::to($this->email)->send(new SendPayslip($this->salary));

        return redirect()->route('salary-view', $this->salary->employee->id)
            ->with('message.success', 'Sending emails in the background.');
    }

    public function addEmail(): void
    {
        $this->emails[] = '';
    }

    public function removeEmails(int $idx): void
    {
        array_splice($this->emails, $idx, 1);
    }
}
