<?php

namespace App\Livewire\Proposals;

use App\Models\Proposals\ProposalTemplate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListProposalTemplates extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public function render()
    {
        $records = ProposalTemplate::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.proposals.list-proposal-templates', compact('records'));
    }
}
