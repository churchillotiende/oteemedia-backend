<?php

namespace App\Livewire\AccountCharges;

use App\Models\AccountCharge;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ViewAccountCharge extends Component
{
    public ?string $search;

    public function delete($id)
    {
        $accountCharge = AccountCharge::findOrFail($id);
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

        return view('livewire.account-charges.view-account-charge', compact('accountCharges'));
    }
}
