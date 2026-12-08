<?php

namespace App\Livewire\Director;

use App\Models\Director\Minute;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListMinutes extends Component
{
    public $search;

    use WithPagination;

    public function render()
    {
        $records = Minute::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                function (Builder $query) {
                    $query->where('title', 'like', "%{$this->search}%");
                }
            )
            ->paginate(10);

        return view('livewire.director.list-minutes', compact('records'));
    }
}
