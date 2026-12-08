<?php

namespace App\Livewire\CreditNotes;

use App\Models\Account;
use App\Models\Client;
use App\Models\CreditNote;
use App\Models\FinancialPeriod;
use App\Models\Invoice;
use App\Models\Tax;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditCreditNote extends Component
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

    public ?CreditNote $creditNote;

    public $taxes;

    public $invoices;

    public $tax_value;

    public function mount(?int $id = null): void
    {
        $this->creditNote = $id ? CreditNote::findOrFail($id) : new CreditNote;

        $this->clients = Client::all();
        $this->taxes = Tax::all();
        $this->invoices = Invoice::all();
        $this->client_id = $this->creditNote->client_id;
        $this->date = $this->creditNote->date;
        $this->tax_type = $this->creditNote->tax_type;
        $this->invoice_id = $this->creditNote->invoice_id;
        $this->tax_rate = $this->creditNote->tax_rate;
        $this->amount = $this->creditNote->amount;
        $this->notes = $this->creditNote->notes;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|numeric',
            'date' => 'required|date',
            // 'tax_type' => 'required|string',
            'invoice_id' => 'required|numeric',
            // 'tax_rate' => 'required|numeric',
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
            'client_id.required' => 'This field is required',
            'date.required' => 'This field is required',
            // 'tax_type.required' => 'This field is required',
            'invoice_id.required' => 'This field is required',
            // 'tax_rate.required' => 'This field is required',
            'amount.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        // $this->tax_value = 1 + ($this->tax_rate / 100);

        // if ($this->tax_type == 'inclusive') {
        //     $this->subtotal = $this->amount / $this->tax_value;
        //     $this->tax = $this->amount - $this->subtotal;
        //     $this->total = $this->amount;
        // } else {
        //     $this->subtotal = $this->amount;
        //     $this->tax = $this->amount * ($this->tax_rate / 100);
        //     $this->total = $this->subtotal + $this->tax;
        // }

        try {
            DB::beginTransaction();

            $count = CreditNote::withTrashed()->count();

            $rn = $count + 1;
            $this->reference_number = 'CNO-'.$rn;
            $this->user_id = auth()->user()->id;
            $this->creditNote->reference_number ??= $this->reference_number;
            $this->creditNote->client_id = $this->client_id;
            $this->creditNote->date = $this->date;
            $this->creditNote->tax_type = $this->tax_type;
            $this->creditNote->invoice_id = $this->invoice_id;
            $this->creditNote->tax_rate = $this->tax_rate;
            $this->creditNote->amount = $this->amount;
            $this->creditNote->notes = $this->notes;
            $this->creditNote->user_id = $this->user_id;
            $this->creditNote->subtotal = $this->amount;
            $this->creditNote->tax = $this->amount;
            $this->creditNote->total = $this->amount;
            // $this->creditNote->subtotal = $this->subtotal;
            // $this->creditNote->tax = $this->tax;
            // $this->creditNote->total = $this->total;
            $this->creditNote->save();

            $this->creditNote->invoice->increment('credit', $this->creditNote->total);

            //TODO :Edit invoice status

            // $this->post_transaction($this->creditNote);

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                $this->post_transaction($this->creditNote);
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('credit-notes.index')->with('message.success', 'Credit Note updated successfully!');
    }

    public function render()
    {
        return view('livewire.credit-notes.edit-credit-note');
    }

    public function updated($property)
    {
        if ($property == 'client_id') {
            $this->invoices = Invoice::where('client_id', $this->client_id)->get();
        }

        if ($property == 'invoice_id') {
            $invoice = Invoice::where('id', $this->invoice_id)->first();

            $this->tax_type = $invoice->tax_type;
            $this->tax_rate = $invoice->tax;
            $this->amount = $invoice->total;
        }
    }

    public function post_transaction($result)
    {
        $account = Account::where('system', 'receivable')->first(['id']);
        $tr_category = TransactionCategory::where('code', 'credit_note')->first(['id', 'code']);

        $count = Transaction::withTrashed()->count();
        $rno = $count + 1;
        $tno = 'TR'.$rno;

        // credit Receivable Account (Debtors)
        $tr_data = [
            'reference_number' => $tno,
            'account_id' => $account->id,
            'transaction_category_id' => $tr_category->id,
            'credit' => $this->creditNote->total,
            'transaction_date' => $result->date,
            'transaction_type' => $tr_category->code,
            'transaction_reference' => $result->id,
            'user_id' => auth()->user()->id,
            'note' => $result->notes,
            'client_id' => $result->client_id,

        ];

        // debit Customer Income (intermediary ledger account)
        // $account = Account::where('system', 'client_income')->first(['id']);
        // $tr_data[] = array_replace($data, [
        //     'account_id' => $account->id,
        //     'debit' => $result->subtotal,
        // ]);

        // debit Revenue Account (Income)
        $tr_data[] = array_replace($tr_data, [
            'account_id' => Invoice::where('id', $result->invoice_id)->value('account_id'),
            'debit' => $this->subtotal,
        ]);

        // debit tax (VAT)
        $account = Account::where('system', 'tax')->first(['id']);
        $tr_data[] = array_replace($tr_data, [
            'account_id' => $account->id,
            'debit' => $result->tax ? $result->tax : 0,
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
        Transaction::create($tr_data);
        // aggregate_account_transactions();
    }
}
