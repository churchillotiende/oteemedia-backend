<?php

namespace App\Livewire\DebitNotes;

use App\Models\Account;
use App\Models\Client;
use App\Models\DebitNote;
use App\Models\FinancialPeriod;
use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\Tax;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditDebitNote extends Component
{
    public ?Collection $suppliers;

    public $taxes = [];

    public ?int $supplier_id;

    public $date;

    public $tax_type;

    public $invoice_id;

    public $tax;

    public $tax_value;

    public $amount;

    public $notes;

    public $invoices = [];

    public $reference_number;

    public $user_id;

    public $sub_total;

    public $total_tax;

    public $total = 0;

    public ?DebitNote $debitNote;

    public function mount(?int $id = null): void
    {
        $this->debitNote = $id ? DebitNote::findOrFail($id) : new DebitNote;

        $this->suppliers = Supplier::query()->select('name', 'id')->get();
        $this->taxes = Tax::all();
        $this->invoices = Invoice::all();

        // $this->debitNote = DebitNote::findOrFail($id);
        $this->supplier_id = $this->debitNote->supplier_id ?? -1;
        $this->date = $this->debitNote->date;
        $this->tax_type = $this->debitNote->tax_type;
        $this->invoice_id = $this->debitNote->invoice_id;
        $this->tax = $this->debitNote->tax;
        $this->amount = $this->debitNote->amount;
        $this->notes = $this->debitNote->notes;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => 'required|numeric',
            'date' => 'required|date',
            'tax_type' => 'required|string',
            'invoice_id' => 'required|exists:invoices,id',
            'tax' => 'required|numeric',
            'notes' => 'nullable',
            'amount' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $invoice = Invoice::findOrFail($this->invoice_id);
                    if ($value > $invoice->total) {
                        $fail('The amount cannot be more than the invoice amount.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'This field is required',
            'date.required' => 'This field is required',
            'tax_type.required' => 'This field is required',
            'invoice_id.required' => 'This field is required',
            'tax.required' => 'This field is required',
            'amount.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        $this->tax_value = floatval(($this->tax / 100) * $this->amount);

        if ($this->tax_type == 'inclusive') {
            $this->sub_total = floatval($this->amount - $this->tax_value);
            $this->total_tax = $this->amount - $this->sub_total;
            $this->total = $this->amount;
        } else {
            $this->sub_total = $this->amount;
            $this->total_tax = $this->amount * ($this->tax / 100);
            $this->total = $this->sub_total + $this->total_tax;
        }
        try {
            DB::beginTransaction();

            $count = DebitNote::withTrashed()->count();
            $rn = $count + 1;
            $this->reference_number = 'DNO-'.$rn;
            $this->user_id = auth()->user()->id;

            $this->debitNote->supplier_id = $this->supplier_id;
            $this->debitNote->reference_number ??= $this->reference_number;
            $this->debitNote->date = $this->date;
            $this->debitNote->tax_type = $this->tax_type;
            $this->debitNote->invoice_id = $this->invoice_id;
            $this->debitNote->tax = $this->tax;
            $this->debitNote->amount = $this->amount;
            $this->debitNote->notes = $this->notes;
            $this->debitNote->sub_total = $this->sub_total;
            $this->debitNote->total_tax = $this->total_tax;
            $this->debitNote->total = $this->total;
            $this->debitNote->user_id = $this->user_id;
            $this->debitNote->save();

            if ($this->debitNote->invoice->paid() + $this->debitNote->total == '0') {
                Invoice::where('id', $this->debitNote->invoice_id)->update([
                    'status' => 'PAID',
                ]);
            }

            if ($this->debitNote->invoice->paid() + $this->debitNote->total > '0') {
                Invoice::where('id', $this->debitNote->invoice_id)->update([
                    'status' => 'PARTIALY-PAID',
                ]);
            }

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                $this->post_transaction($this->debitNote);
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('debit-notes.index')->with('message.success', 'Debit Note updated successfully!');
    }

    public function updated($property)
    {
        if ($property == 'supplier_id') {
            $this->invoices = Invoice::where('supplier_id', $this->supplier_id)->get();
        }
        if ($property == 'invoice_id') {
            $invoice = Invoice::where('id', $this->invoice_id)->first();

            $this->tax_type = $invoice->tax_type;
            $this->tax = $invoice->tax;
            $this->amount = $invoice->total;
        }
    }

    public function render()
    {
        return view('livewire.debit-notes.edit-debit-note');
    }

    public function post_transaction($result)
    {
        $account = Account::where('system', 'receivable')->first(['id']);

        $tr_category = TransactionCategory::where('code', 'debit_note')->first(['id', 'code']);

        $count = Transaction::withTrashed()->count();
        $rno = $count + 1;
        $tno = 'TR'.$rno;

        // debit Receivable Account (Creditors)
        $tr_data = [
            'reference_number' => $tno,
            'account_id' => $account->id,
            'transaction_category_id' => $tr_category->id,
            'debit' => $this->total,
            'transaction_date' => $result->date,
            'transaction_type' => $tr_category->code,
            'transaction_reference' => $result->id,
            'user_id' => auth()->user()->id,
            'note' => $result->notes,
            'supplier_id' => $result->supplier_id,
        ];

        // credit Customer Income (intermediary ledger account)
        // $account = Account::where('system', 'client_income')->first(['id']);
        // $tr_data[] = array_replace($data, [
        //     'account_id' => $account->id,
        //     'credit' => $result->subtotal,
        // ]);

        // Credit Revenue Account (Income)
        $tr_data[] = array_replace($tr_data, [
            // 'account_id' => Invoice::find($result->invoice_id)->account_id,
            'account_id' => Invoice::where('id', $result->invoice_id)->value('account_id'),
            'credit' => $this->sub_total,
        ]);

        // credit tax (VAT)
        $account = Account::where('system', 'tax')->first(['id']);
        $tr_data[] = array_replace($tr_data, [
            'account_id' => $account->id,
            'credit' => $result->tax,
            'supplier_id' => $result->supplier_id,
        ]);

        foreach ($tr_data as $i => $tr) {
            if (isset($tr['credit']) && $tr['credit'] > 0) {
                $tr['debit'] = 0;
            }
            if (isset($tr['debit']) && $tr['debit'] > 0) {
                $tr['credit'] = 0;
            }
            $tr_data[$i] = $tr;
        }
        // TO DO (Update Records instead of duplicating(transactions table))
        // $existingTransaction = Transaction::query()
        //     ->where('transaction_reference', $result->id)
        //     ->get(); // Execute the query to get the actual records

        // if ($existingTransaction->isNotEmpty()) {
        //     // Use isNotEmpty to check if records exist
        //     // Update all matching transactions with $cr_data
        //     $existingTransaction->each(function ($transaction) use ($cr_data) {
        //         $transaction->update($tr_data[]);
        //     });
        // } else {
        //     // Create a new transaction if none exist
        //     Transaction::create($tr_data);
        // }
    }
}
