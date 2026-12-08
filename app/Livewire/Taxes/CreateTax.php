<?php

namespace App\Livewire\Taxes;

use App\Models\Tax;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateTax extends Component
{
    public $name;

    public $tax;

    public function submit()
    {
        $data = $this->validate([
            'name' => 'required|string',
            'tax' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();
            $tax = Tax::create($data);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        session()->flash('success', 'Tax created successfully!');

        return redirect()->route('taxes.index');
    }

    public function render()
    {
        return view('livewire.taxes.create-tax');
    }
}
