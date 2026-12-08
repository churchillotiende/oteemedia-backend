<?php

namespace App\Livewire\BankReconciliation;

use App\Models\BankAccount;
use App\Models\BankReconciliation;
use App\Models\BankReconciliationTransaction;
use App\Models\Transaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class EditBankReconciliation extends Component
{
    public ?BankReconciliation $reconciliation;

    public ?array $selectedTransactions = [];

    public ?int $bankAccountId;

    public ?string $start_date;

    public ?string $end_date;

    #[Computed()]
    public function bankAccounts(): Collection
    {
        return BankAccount::query()
            ->select('id', 'account_name')
            ->orderBy('account_name')
            ->get();
    }

    #[Computed()]
    public function transactions(): Collection
    {
        return Transaction::query()
            ->orderByDesc('id')
            ->get();
    }

    public function mount(?int $id = null): void
    {
        $this->reconciliation = $id ? BankReconciliation::findOrFail($id) : new BankReconciliation;
    }

    public function render()
    {
        return view('livewire.bank-reconciliation.edit-bank-reconciliation');
    }

    public function rules(): array
    {
        return [
            'selectedTransactions' => 'required',
            'bankAccountId' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'selectedTransactions.required' => 'You must select a transaction.',
            'bankAccountId.required' => 'This field is required.',
            'start_date.required' => 'This field is required.',
            'end_date.required' => 'This field is required.',
        ];
    }

    public function submit()
    {
        $this->validate();

        /** @var Collection $selectedTransactions */
        $selectedTransactions = Transaction::query()
            ->whereIn('id', $this->selectedTransactions)
            ->get();

        \DB::transaction(function () use ($selectedTransactions) {
            $this->reconciliation->account_id = $this->bankAccountId;
            $this->reconciliation->start_date = $this->start_date;
            $this->reconciliation->end_date = $this->end_date;
            $this->reconciliation->system_amount = 0;
            $this->reconciliation->open_amount = 0;
            $this->reconciliation->close_amount = 0;
            $this->reconciliation->user_id = Auth::user()->id;
            $this->reconciliation->transactions = $selectedTransactions->toArray();
            $this->reconciliation->save();

            $added_transactions = [];
            $selectedTransactions->each(function (Transaction $transaction) use (&$added_transactions) {
                $added_transactions[] = BankReconciliationTransaction::query()
                    ->create([
                        'transaction_id' => $transaction->id,
                        'bank_reconciliation_id' => $this->reconciliation->id,
                    ])->id;
            });

            BankReconciliationTransaction::query()
                ->where('bank_reconciliation_id', $this->reconciliation->id)
                ->whereNotIn('id', $added_transactions)
                ->delete();
        });

        return redirect()->route('reconciliations.index')->with('message.success', 'Reconciliation done successfully!');
    }
}
