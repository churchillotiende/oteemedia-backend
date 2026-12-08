<?php

namespace App\Livewire\Transactions;

use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Rap2hpoutre\FastExcel\FastExcel;

class ViewTransactions extends Component
{
    use WithPagination;

    public ?string $search;

    public ?float $totalDebitAmount;

    public ?float $totalCreditAmount;

    public ?int $supplierId;

    public ?string $journalId;

    public ?string $date;

    public ?Collection $suppliers;

    public ?Collection $journals;

    #[Computed]
    public function suppliers(): Collection
    {
        $suppliers = Supplier::query()->select('id', 'name')->get();

        return $suppliers;
    }

    public function journals(): Collection
    {
        $journals = TransactionCategory::query()->select('id', 'name')->distinct()->get();

        return $journals;
    }

    public function mount()
    {
        $this->totalDebitAmount = $this->getTotalDebitAmount();
        $this->totalCreditAmount = $this->getTotalCreditAmount();
        $this->suppliers = $this->suppliers();
        $this->journals = $this->journals();
    }

    public function render()
    {
        $transactions = $this->transactionQuerySet()->paginate(10);

        return view('livewire.transactions.view-transactions', compact('transactions'));
    }

    public function getTotalDebitAmount()
    {
        return $this->transactionQuerySet()->sum('debit');
    }

    public function getTotalCreditAmount()
    {
        return $this->transactionQuerySet()->sum('credit');
    }

    public function transactionQuerySet()
    {
        $transactionQuerySet = Transaction::query()
            ->orderByDesc('id')
            ->when(! empty($this->search), fn (Builder $q) => $q->where('reference_number', 'like', "%{$this->search}%"))
            ->when(! empty($this->date), fn (Builder $q) => $q->where('transaction_date', $this->date))
            ->when(! empty($this->supplierId), fn (Builder $q) => $q->where('supplier_id', $this->supplierId))
            ->when(! empty($this->journalId), fn (Builder $q) => $q->where('transaction_type', $this->journalId));

        return $transactionQuerySet;
    }

    public function exportExcel()
    {
        $journals = $this->transactionQuerySet()->get();
        $formattedjournals = $journals->map(function ($journal) {
            return [
                'DATE' => $journal->transaction_date,
                'REFERENCE NUMBER' => $journal->reference_number,
                'SUPPLIER' => $journal->supplier?->name,
                'TRANSACTION TYPE' => $journal->transaction_type,
                'CREDIT' => $journal->credit,
                'DEBIT' => $journal->debit,
                'ENTERED BY' => $journal->user ? "{$journal->user->first_name} {$journal->user->last_name}" : null,
                'APPROVED BY' => $journal->approver ? "{$journal->approver->name} {$journal->approver->last_name}" : null,
            ];
        });

        $filePath = storage_path('journals.xlsx');

        (new FastExcel($formattedjournals))->export($filePath);

        return response()->download($filePath, 'journals.xlsx');
    }
}
