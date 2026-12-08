<?php

namespace App\Livewire\Banks;

use App\Models\Bank;
use Livewire\Component;

class ViewBank extends Component
{
    public $bank;

    public function mount($id)
    {
        $this->bank = Bank::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.banks.view-bank');
    }
}
