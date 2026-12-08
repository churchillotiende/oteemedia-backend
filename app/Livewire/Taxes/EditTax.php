<?php

namespace App\Livewire\Taxes;

use App\Models\Tax;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditTax extends Component
{
    public $name;

    public $tax;

    public $thisTax;

    public function mount(?int $id = null): void
    {
        $this->thisTax = $id ? Tax::findOrFail($id) : new Tax;

        $this->name = $this->thisTax->name;
        $this->tax = $this->thisTax->tax;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'tax' => 'required|numeric|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'This field is required',
            'tax.required' => 'This field is required',
            'tax.min' => 'Tax cannot be less than 0.',
            'tax.max' => 'Tax cannot be more than 100.',
        ];
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $this->thisTax->name = $this->name;
            $this->thisTax->tax = $this->tax;
            $this->thisTax->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('taxes.index')->with('message.success', 'Record saved successfully!');
    }

    public function render()
    {
        return view('livewire.taxes.edit-tax');
    }
}
