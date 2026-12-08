<?php

namespace App\Livewire\Banking;

use App\Models\Banking\Cheque;
use Livewire\Component;

class ListCheques extends Component
{
    public function querySet()
    {
        $querySet = Cheque::query()
            ->with(['mediables', 'payment'])
            ->select('id', 'title', 'description', 'payment_id');

        return $querySet;

    }

    public function render()
    {
        $cheques = $this->querySet()->paginate(10);

        return view('livewire.banking.list-cheques', compact('cheques'));
    }
}
