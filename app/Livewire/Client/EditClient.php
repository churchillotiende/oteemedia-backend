<?php

namespace App\Livewire\Client;

use App\Models\Account;
use App\Models\Client;
use App\Models\Country;
use App\Models\FinancialPeriod;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\ManualJournal;
use App\Models\ManualJournalItem;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditClient extends Component
{
    public $name;

    public $contact_person;

    public $phone_number;

    public $email;

    public $country_id;

    public $address;

    public $tax_id;

    public $is_tax_exempted;

    public $opening_balance;

    public $opening_balance_date;

    public $account_id;

    public $notes;

    public $clientId;

    public $client;

    public $countries = [];

    public $accounts = [];

    public function mount(?int $id = null): void
    {

        $this->client = $id ? Client::findOrFail($id) : new Client;
        $this->accounts = Account::where('account_type', 'Income')->get();
        $this->countries = Country::all();
        $this->name = $this->client->name;
        $this->contact_person = $this->client->contact_person;
        $this->phone_number = $this->client->phone_number;
        $this->email = $this->client->email;
        $this->country_id = $this->client->country_id;
        $this->address = $this->client->address;
        $this->tax_id = $this->client->tax_id;
        $this->is_tax_exempted = $this->client->is_tax_exempted;
        $this->opening_balance = $this->client->opening_balance;
        $this->opening_balance_date = $this->client->opening_balance_date;
        $this->notes = $this->client->notes;
        $this->account_id = $this->client->account_id;
        $this->clientId = $this->client->id;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'contact_person' => 'required|string',
            'phone_number' => 'required|numeric',
            'email' => 'required|email',
            'country_id' => 'required|numeric',
            'address' => 'required',
            'is_tax_exempted' => 'required',
            'tax_id' => 'required_if:is_tax_exempted,0',
            'opening_balance' => 'required|numeric',
            'opening_balance_date' => 'required|date',
            'account_id' => 'required|integer',
            'notes' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'This field is required',
            'contact_person.required' => 'This field is required',
            'phone_number.required' => 'This field is required',
            'email.required' => 'This field is required',
            'country_id.required' => 'This field is required',
            'address.required' => 'This field is required',
            'is_tax_exempted.required' => 'This field is required',
            'tax_id.required_if' => 'This field is required if the client is not tax exempted.',
            'opening_balance.required' => 'This field is required',
            'opening_balance_date.required' => 'This field is required',
            'account_id.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $this->client->name = $this->name;
            $this->client->contact_person = $this->contact_person;
            $this->client->phone_number = $this->phone_number;
            $this->client->email = $this->email;
            $this->client->country_id = $this->country_id;
            $this->client->address = $this->address;
            $this->client->tax_id = $this->tax_id;
            $this->client->is_tax_exempted = $this->is_tax_exempted;
            $this->client->opening_balance = $this->opening_balance;
            $this->client->opening_balance_date = $this->opening_balance_date;
            $this->client->notes = $this->notes;
            $this->client->account_id = $this->account_id;
            $this->client->save();

            if ($this->opening_balance > 0) {

                $openPeriod = FinancialPeriod::where('status', 'open')->first();

                if ($openPeriod->start <= $this->opening_balance_date && $this->opening_balance_date <= $openPeriod->end) {
                    $transactionData = [];
                    //Create an unrecognised sale
                    $note = 'Client-'.$this->client->id.'-Account Opening Balance';

                    $journal = ManualJournal::where('notes', 'LIKE', '%'.$note.'%')->first();
                    if ($journal) {
                        // remove previous transactions
                        Transaction::where(['transaction_reference' => $journal->id, 'note' => $journal->notes])->delete();

                        // update invoice
                        $invoice = Invoice::where('title', $journal->notes)->first();
                        if ($invoice) {
                            $invoice->update([
                                'invoice_date' => $this->opening_balance_date,
                                'due_date' => $this->opening_balance_date,
                                'title' => $note,
                                'subtotal' => $this->opening_balance,
                                'total' => $this->opening_balance,
                                'account_id' => $this->account_id,
                            ]);

                            foreach ($invoice->items as $item) {
                                $item->update([
                                    'item' => $note,
                                    'rate' => $this->opening_balance,
                                    'amount' => $this->opening_balance,
                                ]);
                            }
                        }

                        // recognised sale
                        if ($this->client->account_id) {
                            $journal->update([
                                'date' => $this->opening_balance_date,
                                'notes' => $note,
                                'total_debit' => $this->opening_balance,
                                'total_credit' => $this->opening_balance,
                                'user_id' => auth()->user()->id,
                            ]);

                            $debtor_account = Account::where('system', 'receivable')->first(['id']);
                            $transactionData = array_replace($journal->toArray(), [
                                'open_balance' => $this->opening_balance,
                                'account_id' => $debtor_account->id,
                                'client_id' => $this->client->id,
                            ]);

                            foreach ($journal->items as $item) {
                                if ($item->debit > 0) {
                                    $item->update(['debit' => $this->opening_balance]);
                                } elseif ($item->credit > 0) {
                                    $item->update(['credit' => $this->opening_balance]);
                                }
                            }
                        } else {
                            $journal->delete();
                        }
                    } else {
                        // unrecognised sale

                        $count = Invoice::withTrashed()->count();
                        $rno = $count + 1;
                        $ino = 'INV0'.$rno;
                        $invoice_data = [
                            'client_id' => $this->client->id,
                            'reference_number' => $ino,
                            'invoice_date' => $this->opening_balance_date,
                            'due_date' => $this->opening_balance_date,
                            'tax' => 0,
                            'currency' => null,
                            'exchange_rate' => 1,
                            'title' => $note,
                            'subtotal' => $this->opening_balance,
                            'tax_amount' => 0,
                            'total' => $this->opening_balance,
                            'bank_account_id' => null,
                            'generated_by' => auth()->user()->id,
                            'credit_period' => 0,
                            'terms' => null,
                            'status' => 'UNPAID',
                            'account_id' => $this->account_id,
                            'is_opening_balance' => true,
                        ];
                        $invoice = Invoice::create($invoice_data);
                        $invoiceItem = InvoiceItem::create([
                            'invoice_id' => $invoice->id,
                            'item' => $note,
                            'quantity' => 1,
                            'rate' => $this->opening_balance,
                            'amount' => $this->opening_balance,
                        ]);

                        if ($this->client->account_id) {
                            $count = ManualJournal::withTrashed()->count();
                            $rno = $count + 1;
                            $mno = 'MJ'.$rno;
                            $manualJournal = ManualJournal::create([
                                'reference_number' => $mno,
                                'date' => $this->opening_balance_date,
                                'notes' => $note,
                                'total_debit' => $this->opening_balance,
                                'total_credit' => $this->opening_balance,
                                'user_id' => auth()->user()->id,
                            ]);

                            $debtor_account = Account::where('system', 'receivable')->first(['id']);
                            foreach ([1, 2] as $v) {
                                $manualJournalItemData = [
                                    'manual_journal_id' => $manualJournal->id,
                                    'account_id' => $debtor_account->id,
                                ];
                                if ($v == 1) {
                                    $manualJournalItemData['debit'] = $this->opening_balance;
                                } else {
                                    $balance_account = Account::where('system', 'retained_earning')->first(['id']);
                                    $manualJournalItemData['account_id'] = $balance_account->id;
                                    $manualJournalItemData['credit'] = $this->opening_balance;
                                }
                                ManualJournalItem::create($manualJournalItemData);
                            }

                            //Acounting
                            $transactionData = array_replace($manualJournal->toArray(), [
                                'open_balance' => $this->opening_balance,
                                'account_id' => $debtor_account->id,
                                'client_id' => $this->client->id,
                            ]);

                            // }
                        }
                    }

                    $this->post_transaction((object) $transactionData);
                } else {

                    return redirect()->back()->with('message.danger', 'The opening balance date does not fall in an open financial period.');
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('clients.index')->with('message.success', 'Record saved successfully!');
    }

    public function render()
    {
        return view('livewire.client.edit-client');
    }

    public function post_transaction($result)
    {

        // dd($result);
        // Debit Accounts Receivable (Debtor)
        $tr_category = TransactionCategory::where('code', 'journal_entry')->first(['id', 'code']);
        $count = Transaction::withTrashed()->count();
        $rno = $count + 1;
        $tno = 'TR'.$rno;

        $dr_data = [
            'reference_number' => $tno,
            'account_id' => $result->account_id,
            'transaction_category_id' => $tr_category->id,
            'debit' => $this->opening_balance,
            'transaction_date' => $result->date,
            'transaction_type' => $tr_category->code,
            'transaction_reference' => $result->id,
            'user_id' => auth()->user()->id,
            'client_id' => $result->client_id,
            'note' => $result->notes,
        ];
        Transaction::create($dr_data);

        // Credit Retained Earning (Equity)
        // unset($dr_data['debit'], $dr_data['is_primary']);
        unset($dr_data['debit']);
        $account = Account::where('system', 'retained_earning')->first(['id']);
        $cr_data = array_replace($dr_data, [
            'account_id' => $account->id,
            'credit' => $this->opening_balance,
            'client_id' => $result->client_id,

        ]);
        Transaction::create($cr_data);
        // aggregate_account_transactions();

    }
}
