<?php

namespace App\Livewire\Payroll;

use App\Models\CurrencyConversion;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class CurrencyConverter extends Component
{
    public float $amount = 200;

    public $convertedAmount;

    public $company = 'Cynet';

    public $month;

    public $year;

    public $currency_from;

    public $from_currency;

    public $to_currency;

    public $currency_to;

    public $exchange_rate;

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
            echo $exchangeRates;

            // Perform currency conversion
            $this->convertedAmount = $this->amount * ($exchangeRates[$this->to_currency] / $exchangeRates[$this->from_currency]);

            // Set the converted amount property
            $this->convertedAmount = number_format($this->convertedAmount, 2);
        } catch (\Exception $e) {
            // Handle the exception, e.g., log it or display an error message
            // For debugging purposes, you can also output the exception message
            echo $e->getMessage();
        }
    }

    public function store()
    {
        // dd([
        //     'company' => $this->company,
        //     'month' => $this->month,
        //     'year' => $this->year,
        //     'currency_from' => $this->currency_from,
        //     'currency_to' => $this->currency_to,
        //     'exchange_rate' => $this->exchange_rate,
        // ]);
        $validation = $this->validate([
            'company' => 'required|string|max:255',
            'month' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'currency_from' => 'required|string|max:255',
            'currency_to' => 'required|string|max:255',
            'exchange_rate' => 'required|string|max:255',
        ]);
        try {
            // Find the existing record based on your criteria
            $existingConversion = CurrencyConversion::where(
                'company', $this->company
            )->first();

            // Check if the record exists
            if ($existingConversion) {
                // Update the existing record
                $existingConversion->update([
                    'currency_from' => $this->currency_from,
                    'currency_to' => $this->currency_to,
                    'exchange_rate' => $this->exchange_rate,
                    'year' => $this->year,
                    'month' => $this->month,
                ]);

                // Optional: You may want to refresh the model instance after the update
                $existingConversion->save();

                // Debugging information
            } else {
                // The record doesn't exist, you may want to handle this case accordingly
                echo 'Record not found';
            }
        } catch (\Exception $e) {
            // Handle the exception, e.g., log it or display an error message
            // For debugging purposes, you can also output the exception message
            echo $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.payroll.currency-converter');
    }
}
