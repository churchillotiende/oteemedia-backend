<?php

namespace App\Livewire\Bills;

use App\Models\Bill;
use Livewire\Component;

class EditBill extends Component
{
    public ?Bill $bill;

    public function mount(?int $bill_id = null): void
    {
        $this->bill = $bill_id ? Bill::findOrFail($bill_id) : new Bill;
    }

    public function render()
    {
        return view('livewire.bills.edit-bill');
    }
}
