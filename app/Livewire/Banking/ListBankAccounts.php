<?php

namespace App\Livewire\Banking;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ListBankAccounts extends Component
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
        $bankAccount = BankAccount::findOrFail($this->deleteId);
        $bankAccount->delete();
        session()->flash('success', 'Bank Account has beeen deleted successfully');

        return redirect()->route('bank-accounts.index');
    }

    public function render()
    {
        $bankAccounts = BankAccount::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('account_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.banking.list-bank-accounts', compact('bankAccounts'));

    }
}
