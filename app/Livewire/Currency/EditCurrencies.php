<?php

namespace App\Livewire\Currency;

use App\Models\Currency;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditCurrencies extends Component
{
    public ?Currency $currencyData;

    public $currency;

    public $status;

    public function mount(?int $id = null): void
    {

        $this->currencyData = $id ? Currency::findOrFail($id) : new Currency;
        $this->currency = $this->currencyData->currency;
        $this->status = $this->currencyData->status;
    }

    public function rules(): array
    {
        return [
            'currency' => 'required|string',
            'status' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'currency.required' => 'This field is required',
            'status.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $this->currencyData->currency = strtoupper($this->currency);
            $this->currencyData->status = $this->status;
            $this->currencyData->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('currency.index')->with('message.success', 'Currency saved successfully!');
    }

    public function render()
    {
        return view('livewire.currency.edit-currencies');
    }
}
