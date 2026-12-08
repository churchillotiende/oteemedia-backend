<?php

namespace App\Livewire\DebitNotes;

use App\Models\DebitNote as ModelsDebitNote;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class DebitNote extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $debitNote = ModelsDebitNote::findOrFail($this->deleteId);
        $debitNote->delete();

        return redirect()->route('debit-notes.index')->with('message.success', 'Debit Note has beeen deleted successfully');
    }

    public function render()
    {
        $debitNotes = ModelsDebitNote::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.debit-notes.debit-note', compact('debitNotes'));
    }
}
