<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Knowledgebase\KnowledgebasePublication;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListKnowledgebasePublications extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public function render()
    {
        $records = KnowledgebasePublication::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('title', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.knowledgebase.list-knowledgebase-publications', compact('records'));
    }
}
