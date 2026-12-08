<?php

namespace App\Livewire\Proposals;

use App\Models\Proposals\Proposal;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListPartnerProposal extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public function render()
    {
        $records = Proposal::query()
            ->with(['thematicArea:id,title', 'template:id,name'])
            ->where('partner_id', auth()->user()->partner_id)
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('title', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.proposals.list-partner-proposal', compact('records'));
    }
}
