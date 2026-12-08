<?php

namespace App\Livewire\BankAccount;

use App\Models\BankAccount as ModelsBankAccount;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class BankAccount extends Component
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
        $bankAccount = ModelsBankAccount::findOrFail($this->deleteId);
        $bankAccount->delete();
        session()->flash('success', 'Bank Account has beeen deleted successfully');

        return redirect()->route('bank-accounts.index');
    }

    public function render()
    {
        $bankAccounts = ModelsBankAccount::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('account_number', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.bank-account.bank-account', compact('bankAccounts'));
    }
}
