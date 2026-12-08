<?php

namespace App\Livewire\AccountCharges;

use App\Models\AccountCharge;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class AccountCharges extends Component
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
        $accountCharge = AccountCharge::findOrFail($this->deleteId);
        $accountCharge->delete();

        return redirect()->route('account-charges.index')->with('message.success', 'Record deleted successfully.');
    }

    public function render()
    {
        $accountCharges = AccountCharge::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('bank_account_id', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.account-charges.account-charges', compact('accountCharges'));
    }
}
