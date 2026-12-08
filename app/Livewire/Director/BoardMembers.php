<?php

namespace App\Livewire\Director;

use App\Models\Director\BoardMember;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Component;
use Pdf;

class BoardMembers extends Component
{
    public ?string $search;

    public function render()
    {
        $board_members = BoardMember::query()
            ->orderByDesc('id')
            ->when(! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%"))
            ->paginate(10);

        return view('livewire.director.board-members', compact('board_members'));
    }

    public function exportPdf()
    {
        $boardMembers = $this->getBoardMembers();

        $pdfContent = Pdf::loadView('livewire.printables.board_members', [
            'members' => $boardMembers,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Board Members List'
        );
    }

    public function getBoardMembers(): Collection
    {
        $boardMembers = BoardMember::query()
            ->orderByDesc('id')
            ->when(! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%"))
            ->get();

        return $boardMembers;
    }
}
