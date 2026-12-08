<?php

namespace App\Livewire\Shared;

use App\Models\Shared\ThematicArea;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListThematicAreas extends Component
{
    use WithPagination;

    #[Url()]
    public ?string $search;

    public function render()
    {
        $records = ThematicArea::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('title', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.shared.list-thematic-areas', compact('records'));
    }
}
