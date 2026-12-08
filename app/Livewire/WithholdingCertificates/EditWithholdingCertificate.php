<?php

namespace App\Livewire\WithholdingCertificates;

use App\Models\Account;
use App\Models\Client;
use App\Models\FinancialPeriod;
use App\Models\Invoice;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\WithholdingCertificate;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditWithholdingCertificate extends Component
{
    public $clients = [];

    public $invoices = [];

    public $client_id;

    public $invoice_id;

    public $certificate_date;

    public $amount_withheld;

    public $certificate_serial_no;

    public $payment_date;

    public $withholding_certificate;

    public $notes;

    public $reference_number;

    public $withholdingCertificate;

    public $user_id;

    public $accounts = [];

    public $account_id;

    public function mount(?int $id = null): void
    {
        $this->withholdingCertificate = $id ? WithholdingCertificate::findOrFail($id) : new WithholdingCertificate;

        $this->clients = Client::all();
        $this->invoices = Invoice::all();
        $this->accounts = Account::all();
        $this->client_id = $this->withholdingCertificate->client_id;
        $this->invoice_id = $this->withholdingCertificate->invoice_id;
        $this->account_id = $this->withholdingCertificate->account_id;
        $this->certificate_date = $this->withholdingCertificate->certificate_date;
        $this->amount_withheld = $this->withholdingCertificate->amount_withheld;
        $this->certificate_serial_no = $this->withholdingCertificate->certificate_serial_no;
        $this->payment_date = $this->withholdingCertificate->payment_date;
        $this->withholding_certificate = $this->withholdingCertificate->withholding_certificate;
        $this->notes = $this->withholdingCertificate->notes;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|integer',
            'invoice_id' => 'required|integer',
            'account_id' => 'required|integer',
            'certificate_date' => 'required|date',
            // 'amount_withheld' => 'required|numeric',
            'certificate_serial_no' => 'required|string',
            'payment_date' => 'required|date',
            'withholding_certificate' => 'required|string',

            'amount_withheld' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $invoice = Invoice::findOrFail($this->invoice_id);
                    if ($value > $invoice->total) {
                        $fail('The amount withheld cannot be more than the invoice amount.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'This field is required',
            'invoice_id.required' => 'This field is required',
            'account_id.required' => 'This field is required',
            'certificate_date.required' => 'This field is required',
            // 'amount_withheld.required' => 'This field is required',
            'certificate_serial_no.required' => 'This field is required',
            'payment_date.required' => 'This field is required',
            'withholding_certificate.required' => 'This field is required',
        ];
    }

    public function submit()
    {

        // TODO::Add validation here
        // $this->validate();

        try {
            DB::beginTransaction();

            $count = WithholdingCertificate::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'WTH'.$rno;
            $this->user_id = auth()->user()->id;

            $this->withholdingCertificate->reference_number ??= $this->reference_number;
            $this->withholdingCertificate->client_id = $this->client_id;
            $this->withholdingCertificate->invoice_id = $this->invoice_id;
            $this->withholdingCertificate->account_id = $this->account_id;
            $this->withholdingCertificate->certificate_date = $this->certificate_date;
            $this->withholdingCertificate->amount_withheld = $this->amount_withheld;
            $this->withholdingCertificate->certificate_serial_no = $this->certificate_serial_no;
            $this->withholdingCertificate->payment_date = $this->payment_date;
            $this->withholdingCertificate->withholding_certificate = $this->withholding_certificate;
            $this->withholdingCertificate->notes = $this->notes;
            $this->withholdingCertificate->user_id = $this->user_id;
            $this->withholdingCertificate->save();

            $transactions = Transaction::where('transaction_reference', $this->withholdingCertificate->id)->get();
            foreach ($transactions as $t) {
                $t->delete();
            }

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->payment_date && $this->payment_date <= $openPeriod->end) {
                $this->post_transaction($this->withholdingCertificate);
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            // $this->post_transaction($this->withholdingCertificate);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('withholding-certificates.index')->with('message.success', 'Withholding Certificate updated successfully!');
    }

    public function render()
    {
        return view('livewire.withholding-certificates.edit-withholding-certificate');
    }

    public function updated($index)
    {
        $this->invoices = Invoice::where('client_id', $this->client_id)->get();
    }

    public function post_transaction($result)
    {
        // credit Accounts Receivable (Debtors)
        $account = Account::where('system', 'receivable')->first(['id']);
        $transactionCategory = TransactionCategory::where('code', 'withholding_tax')->first(['id', 'code']);

        $count = Transaction::withTrashed()->count();
        $rno = $count + 1;
        $tno = 'TR'.$rno;

        $cr_data = [
            'reference_number' => $tno,
            'account_id' => $account->id,
            'transaction_category_id' => $transactionCategory->id,
            'credit' => $this->amount_withheld,
            'transaction_date' => $result->payment_date,
            'transaction_type' => $transactionCategory->code,
            'transaction_reference' => $result->id,
            'user_id' => auth()->user()->id,
            'note' => $result->notes,
        ];
        Transaction::create($cr_data);

        // debit Withholding Account
        $account = Account::when($result->withholding_certificate == 'VAT', function ($q) {
            $q->where('system', 'withholding_vat');
        })->when($result->withholding_certificate == 'TAX', function ($q) {
            $q->where('system', 'withholding_inc');
        })->first();

        unset($cr_data['credit']);
        $dr_data = array_replace($cr_data, [
            'account_id' => $account->id,
            'debit' => $result->amount_withheld,
        ]);
        Transaction::create($dr_data);
        // aggregate_account_transactions();
    }
}
