<?php

namespace App\Livewire\Banking;

use App\Models\Banking\AccountTransfer;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ListBankAccountTransfers extends Component
{
    public ?int $deleteId;

    public ?string $search;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $accountTransfer = AccountTransfer::findOrFail($this->deleteId);
        $accountTransfer->delete();
        session()->flash('success', 'Bank Account has beeen deleted successfully');

        return redirect()->route('bank-accounts.index');
    }

    public function render()
    {
        $accountTransfers = AccountTransfer::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('account_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.banking.list-bank-account-transfers', compact('accountTransfers'));

    }
}
