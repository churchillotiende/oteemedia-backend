<?php

namespace App\Livewire\Banking;

use App\Models\Banking\Cheque;
use Livewire\Component;

class ShowCheque extends Component
{
    public ?Cheque $cheque;

    public $mediables;

    public function mount($id)
    {
        $this->cheque = Cheque::query()
            ->with('mediables.media')
            ->findOrFail($id);

        $this->mediables = $this->cheque->mediables;
    }

    public function render()
    {
        return view('livewire.banking.show-cheque');
    }
}
