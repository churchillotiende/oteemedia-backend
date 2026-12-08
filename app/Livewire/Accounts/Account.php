<?php

namespace App\Livewire\Accounts;

use App\Models\Account as ModelsAccount;
use App\Models\Shared\CurrencyConversionRate;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Account extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public $rates;

    public $currency_conversion_rate_id;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function mount()
    {
        $this->rates = CurrencyConversionRate::get();
        $this->currency_conversion_rate_id = -1;
    }

    public function delete()
    {
        $account = ModelsAccount::findOrFail($this->deleteId);

        if ($account->system != null) {
            return redirect()->route('accounts.index')->with('message.danger', 'This account cannot be deleted.');
        }
        $account->delete();

        return redirect()->route('accounts.index')->with('message.success', 'Account has beeen deleted successfully');
    }

    public function render()
    {
        $accounts = ModelsAccount::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.accounts.account', compact('accounts'));
    }

    public function updated($property)
    {
        if ($property === 'currency_conversion_rate_id') {

            $rate = CurrencyConversionRate::findOrFail($this->currency_conversion_rate_id);
            $conversion_rate = $rate->conversion_rate;

            $accounts = ModelsAccount::query()
                ->get();

            foreach ($accounts as $account) {
                $account['currency_conversion_rate_id'] = $this->currency_conversion_rate_id;
                $account->save();
            }
        }
    }
}
