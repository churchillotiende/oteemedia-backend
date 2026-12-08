<?php

namespace App\Livewire\Shared;

use App\Models\Shared\CurrencyConversionRate;
use DB;
use Exception;
use Livewire\Component;

class EditCurrencyConversionRate extends Component
{
    public ?string $currency_from;

    public ?string $currency_to;

    public $conversion_rate;

    public ?CurrencyConversionRate $rate;

    public $rules = [
        'currency_from' => 'required|string',
        'currency_to' => 'required|string',
        'conversion_rate' => 'required|numeric',
    ];

    public function render()
    {
        return view('livewire.shared.edit-currency-conversion-rate');
    }

    public function mount(?int $id = null): void
    {
        $this->rate = $id ? CurrencyConversionRate::findOrFail($id) : new CurrencyConversionRate;

        $this->currency_from = $this->rate->currency_from;
        $this->currency_to = $this->rate->currency_to;
        $this->conversion_rate = $this->rate->conversion_rate;
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $this->rate->currency_from = $this->currency_from;
            $this->rate->currency_to = $this->currency_to;
            $this->rate->conversion_rate = $this->conversion_rate;
            $this->rate->save();

            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }

        return redirect()->route('currency-conversion-rates.list')->with('message.success', 'Currency Conversion Rate updated successfully');

    }
}
