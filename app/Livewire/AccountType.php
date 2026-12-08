<?php

namespace App\Livewire;

use App\Models\AccountType as ACT;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class AccountType extends Component
{
    use WithPagination;

    public ?string $search;

    public function delete($id)
    {
        $accountType = ACT::where('id', $id)->first();
        $accountType->delete();

        return redirect()->route('account-type.index')->with('message.success', 'Account Type has beeen deleted successfully');
    }

    public function render()
    {
        $accountTypes = ACT::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.account_type.account-type', compact('accountTypes'));
    }
}
