<?php

namespace App\Livewire\Shared;

use App\Models\Shared\CurrencyConversionRate;
use Livewire\Component;

class ListCurrencyConversionRates extends Component
{
    public function mount() {}

    public function render()
    {
        $rates = CurrencyConversionRate::query()->orderByDesc('id')->paginate(10);

        return view('livewire.shared.list-currency-conversion-rates', compact('rates'));
    }
}
