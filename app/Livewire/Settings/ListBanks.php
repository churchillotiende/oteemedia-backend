<?php

namespace App\Livewire\Settings;

use App\Models\Bank;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ListBanks extends Component
{
    public $search;

    public function render()
    {
        $banks = Bank::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.settings.list-banks', compact('banks'));
    }
}
