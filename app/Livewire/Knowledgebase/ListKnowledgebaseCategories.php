<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Knowledgebase\KnowledgebaseCategory;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListKnowledgebaseCategories extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public function render()
    {
        $records = KnowledgebaseCategory::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.knowledgebase.list-knowledgebase-categories', compact('records'));
    }
}
