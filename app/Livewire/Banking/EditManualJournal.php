<?php

namespace App\Livewire\Banking;

use App\Models\Account;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class EditManualJournal extends Component
{
    public Transaction $manualJournal;

    public ?Collection $bankAccounts;

    public ?Collection $chartOfAccounts;

    public ?string $debit;

    public ?string $credit;

    public ?float $amount;

    public ?int $account_id;

    public ?int $bank_account_id;

    public $file;

    public function getBankAccounts()
    {
        $bankAccounts = BankAccount::query()
            ->select('id', 'account_name')
            ->get();

        return $bankAccounts;
    }

    public function getChartOfAccounts()
    {
        $chartOfAccounts = Account::query()
            ->select('id', 'name')
            ->get();

        return $chartOfAccounts;
    }

    public function mount()
    {
        $this->bankAccounts = $this->getBankAccounts();
        $this->chartOfAccounts = $this->getChartOfAccounts();
    }

    public function render()
    {
        return view('livewire.banking.edit-manual-journal');
    }

    public function updated($property) {}
}
