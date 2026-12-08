<?php

namespace App\Livewire\Accounts;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Pdf;
use Rap2hpoutre\FastExcel\FastExcel;

class ShowAccount extends Component
{
    public ?Account $account;

    public ?string $search;

    public ?string $startDate;

    public ?string $endDate;

    public function mount(int $id)
    {
        $this->account = $this->accountQuerySet()->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.accounts.show-account');
    }

    public function accountQuerySet()
    {
        $account = Account::query()->with('transactions', function ($query) {
            $query->when(! empty($this->search), fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%"));
            $query->when(! empty($this->startDate), fn (Builder $q) => $q->whereDate('date', '>=', $this->startDate));
            $query->when(! empty($this->endDate), fn (Builder $q) => $q->whereDate('date', '>=', $this->endDate));
        });

        return $account;
    }

    public function exportPdf()
    {
        $pdfContent = Pdf::loadView('livewire.printables.account_transactions', [
            'account' => $this->account,
        ])->output();

        return response()->streamDownload(fn () => print $pdfContent, 'Account Transactions.pdf');
    }

    public function exportExcel()
    {
        $formattedTransactions = $this->account->transactions->map(function (Transaction $transaction) {
            return [
                'REFERENCE NUMBER' => $transaction->reference_number,
                'TRANSACTION DATE' => $transaction->transaction_date,
                'TRANSACTION TYPE' => $transaction->transaction_type,
                'DEBIT' => $transaction->debit,
                'CREDIT' => $transaction->credit,
            ];
        });

        $filePath = storage_path('account_transactions.xlsx');
        (new FastExcel($formattedTransactions))->export($filePath);

        return response()->download($filePath, 'Account Transactions.xlsx');
    }
}
