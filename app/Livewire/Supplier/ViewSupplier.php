<?php

namespace App\Livewire\Supplier;

use App\Models\Expense;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Rap2hpoutre\FastExcel\FastExcel;

class ViewSupplier extends Component
{
    public $supplier;

    public $expenses = [];

    public $emails = [];

    public ?array $items;

    public $statementOnAccount;

    public ?Collection $transactions;

    public function mount($id)
    {
        $this->supplier = Supplier::findOrFail($id);
        $this->expenses = Expense::where('supplier_id', $this->supplier->id)->get();
        $this->statementOnAccount = $this->getStatementOnAccount();
        $this->emails = [];
        $this->items = [];

        $this->transactions = $this->getTransaction($this->supplier->id);
    }

    public function render()
    {

        return view('livewire.supplier.view-supplier');
    }

    public function getStatementOnAccount()
    {
        $expenses = Expense::where('supplier_id', $this->supplier->id)->with('expensePayments')->get();

        $i = 0;
        $statement = collect();
        foreach ($expenses as $bill) {
            $i++;
            $bill_id = $bill->id;
            $bill_record = (object) [
                'id' => $i,
                'date' => $bill->date,
                'type' => 'expense',
                'note' => "{$bill->notes}",
                'debit' => 0,
                'credit' => $bill->amount,
                'bill_id' => $bill_id,
            ];

            $payments = collect();
            foreach ($bill->expensePayments as $pmt) {

                $i++;
                $reference = $pmt->reference_number;
                $account = $pmt->expenseAccount->name;
                $amount = $pmt->amount;
                $payment_mode = ucfirst($pmt->payment_mode);
                $record = (object) [
                    'id' => $i,
                    'date' => $pmt->date,
                    'type' => 'payment',
                    'note' => "reference: {$reference} mode: {$payment_mode} account: {$account} amount: {$amount}",
                    'debit' => $pmt->amount,
                    'credit' => 0,
                    'bill_id' => $bill_id,
                    'payment_item_id' => $pmt->id,
                ];
                $payments->add($record);
            }
            $statement->add($bill_record);
            $statement = $statement->merge($payments);
        }

        $bills = collect();
        foreach ($statement as $row) {
            if ($row->type == 'expense') {
                $bills->add($row);
            } else {
                $last_bill = $bills->last();
                if ($last_bill->bill_id == $row->bill_id) {
                    $last_bill->debit += $row->debit;
                }
            }
        }

        return $bills;
    }

    public function printSupplierStatementOnAccount($id)
    {
        dd('Printing');
    }

    public function exportExcel()
    {
        $expenses = Expense::where('supplier_id', $this->supplier->id)->get();

        $formattedExpenses = $expenses->map(function ($expense) {
            return [
                'Transaction Number' => $expense->reference_number,
                'Date' => $expense->date,
                'Status' => $expense->status,
                'Amount' => $expense->amount,
                'Paid' => $expense->paid(),
            ];
        });

        $filePath = storage_path("Supplier Statement {$this->supplier->name}.xlsx");

        (new FastExcel($formattedExpenses))->export($filePath);

        return response()->download($filePath, "Supplier Statement {$this->supplier->name}.xlsx");

    }

    public function getTransaction($supplierId)
    {
        $transaction = Transaction::query()
            ->where('supplier_id', $supplierId)
            ->get();

        return $transaction;
    }
}
