<?php

namespace App\Livewire\Shared;

use App\Models\Shared\SystemCode;
use Livewire\Component;

class ListSystemCodes extends Component
{
    public function fetchData() {}

    public function mount()
    {
        $this->fetchData();
    }

    public function render()
    {
        $querySet = SystemCode::query();
        $codes = $querySet->paginate(10);

        return view('livewire.shared.list-system-codes', compact('codes'));
    }
}
