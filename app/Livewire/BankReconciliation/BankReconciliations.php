<?php

namespace App\Livewire\BankReconciliation;

use App\Models\BankReconciliation;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class BankReconciliations extends Component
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
        $reconciliation = BankReconciliation::findOrFail($this->deleteId);
        $reconciliation->delete();

        return redirect()->route('reconciliations.index')->with('message.success', 'Reconciliation has beeen deleted successfully');
    }

    public function render()
    {
        $reconciliations = BankReconciliation::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.bank-reconciliation.bank-reconciliations', compact('reconciliations'));
    }
}
