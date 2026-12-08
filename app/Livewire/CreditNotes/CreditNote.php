<?php

namespace App\Livewire\CreditNotes;

use App\Models\CreditNote as ModelsCreditNote;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class CreditNote extends Component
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
        $creditNote = ModelsCreditNote::findOrFail($this->deleteId);
        $creditNote->delete();

        return redirect()->route('credit-notes.index')->with('message.success', 'Credit Note  has beeen deleted successfully');
    }

    public function render()
    {
        $creditNotes = ModelsCreditNote::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.credit-notes.credit-note', compact('creditNotes'));
    }
}
