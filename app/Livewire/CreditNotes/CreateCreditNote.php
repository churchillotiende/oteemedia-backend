<?php

namespace App\Livewire\CreditNotes;

use App\Models\Client;
use App\Models\CreditNote;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tax;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateCreditNote extends Component
{
    public $clients = [];

    public $client_id;

    public $date;

    public $tax_type;

    public $invoice_id;

    public $tax_rate;

    public $amount;

    public $notes;

    public $subtotal;

    public $tax;

    public $total;

    public $reference_number;

    public $user_id;

    public $taxes;

    public $invoices;

    public $tax_value;

    public function mount()
    {
        $this->clients = Client::all();
        $this->taxes = Tax::all();
        $this->invoices = Invoice::all();
    }

    public function submit()
    {
        $this->tax_value = 1 + ($this->tax_rate / 100);

        if ($this->tax_type == 'inclusive') {
            $this->subtotal = $this->amount / $this->tax_value;
            $this->tax = $this->amount - $this->subtotal;
            $this->total = $this->amount;
        } else {
            $this->subtotal = $this->amount;
            $this->tax = $this->amount * ($this->tax_rate / 100);
            $this->total = $this->subtotal + $this->tax;
        }

        $count = CreditNote::withTrashed()->count();

        $rn = $count + 1;
        $this->reference_number = 'CNO-'.$rn;
        $this->user_id = auth()->user()->id;

        try {
            DB::beginTransaction();
            $creditNote = CreditNote::create([
                'client_id' => $this->client_id,
                'date' => $this->date,
                'tax_type' => $this->tax_type,
                'invoice_id' => $this->invoice_id,
                'tax_rate' => $this->tax_rate,
                'amount' => $this->amount,
                'notes' => $this->notes,
                'subtotal' => $this->subtotal,
                'tax' => $this->tax,
                'total' => $this->total,
                'reference_number' => $this->reference_number,
                'user_id' => $this->user_id,
            ]);

            $invoice = $creditNote->invoice;

            $count = Payment::withTrashed()->count();
            $rno = $count + 1;
            $crn = 'PN'.$rno;
            $payment = Payment::create([
                'reference_number' => $crn,
                'payment_date' => $this->date,
                'payment_method' => 'CREDIT NOTE',
                'amount' => $this->amount,
                'receipt_no' => $creditNote->reference_number,
                'payable_type' => Payment::INVOICE,
                'payable_id' => $invoice->id,
                'notes' => 'CREDIT NOTE FOR INVOICE '.$invoice->reference_number,
                'user_id' => auth()->user()->id,
            ]);

            // $transaction_category_id = TransactionCategory::where('code', 'credit_note')->first()->id;
            // // $account_id = Account::where()->first()->id;
            // $count = Payment::withTrashed()->count();
            // $rno = $count + 1;
            // $trn = 'TR' . $rno;
            // $transaction = [
            //     'reference_number' => $trn,
            //     'account_id' => 1,
            //     'transaction_category_id' => $transaction_category_id,
            //     'debit' => 0,
            //     'credit' => $this->amount,
            //     'transaction_date' => $this->date,
            //     'transaction_type' => $payment->reference_number,
            //     'transaction_reference' => $payment->id,
            //     'user_id' => auth()->user()->id,
            // ];

            // Transaction::create($transaction);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }

        return redirect()->route('credit-notes.index')->with('message.success', 'Credit Note created successfully!');
    }

    public function updated($index)
    {
        $this->invoices = Invoice::where('client_id', $this->client_id)->get();
    }

    public function render()
    {
        return view('livewire.credit-notes.create-credit-note');
    }
}
