<?php

namespace App\Livewire\Supplier;

use App\Imports\SuppliersImport;
use App\Models\Account;
use App\Models\Bank;
use App\Models\BankBranch;
use App\Models\Country;
use App\Models\Expense;
use App\Models\FinancialPeriod;
use App\Models\ManualJournal;
use App\Models\ManualJournalItem;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Excel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditSupplier extends Component
{
    use WithFileUploads;

    public $name;

    public $contact_person;

    public $phone_number;

    public $work_phone;

    public $email;

    public $country_id;

    public $address;

    public $vat_number;

    public $is_tax_exempted;

    public $opening_balance;

    public $opening_balance_date;

    public ?int $bank_id;

    public $bank_code;

    public $account_name;

    public $account_number;

    public $notes;

    public $countries;

    public $banks;

    public $branches;

    public $accounts;

    public $branch_id;

    public $account_id;

    public $supplier;

    public ?string $supplier_type;

    public ?string $currency;

    public ?string $company_name;

    public ?string $billed_from;

    public ?string $shipped_to;

    public ?string $billing_rate_level;

    public ?string $payment_terms;

    public ?string $spouse_name;

    public ?string $supplier_since;

    public ?string $contacts_birthday;

    public ?string $website;

    public $credit_limit;

    public ?string $name_on_cheque;

    public ?string $tax_code;

    public ?string $business_number;

    public $file;

    #[Computed()]
    public function banks(): Collection
    {

        $banks = Bank::query()
            ->select('id', 'name')
            ->get();

        return $banks;
    }

    public function mount(?int $id = null): void
    {
        $this->supplier = $id ? Supplier::findOrFail($id) : new Supplier;

        $this->countries = Country::query()->get();
        $this->banks = $this->banks();
        $this->branches = BankBranch::all();
        $this->accounts = Account::where('account_type', 'Expense')->get();
        $this->name = $this->supplier->name ?? '';
        $this->contact_person = $this->supplier->contact_person ?? '';
        $this->phone_number = $this->supplier->phone_number ?? '';
        $this->email = $this->supplier->email ?? '';
        $this->country_id = $this->supplier->country_id ?? 119;
        $this->address = $this->supplier->address ?? '';
        $this->vat_number = $this->supplier->vat_number ?? '';
        $this->is_tax_exempted = $this->supplier->is_tax_exempted ?? 0;
        $this->account_name = $this->supplier->account_name ?? '';
        $this->account_number = $this->supplier->account_number ?? '';
        $this->branch_id = $this->supplier->branch_id ?? null;
        $this->account_id = $this->supplier->account_id ?? null;
        $this->notes = $this->supplier->notes ?? '';
        $this->supplier_type = $this->supplier->supplier_type ?? 'Supplies';
        $this->currency = $this->supplier->currency ?? 'USD';
        $this->company_name = $this->supplier->company_name ?? '';
        $this->billed_from = $this->supplier->billed_from ?? '';
        $this->shipped_to = $this->supplier->shipped_to ?? '';
        $this->billing_rate_level = $this->supplier->billing_rate_level ?? '';
        $this->credit_limit = $this->supplier->credit_limit ?? null;
        $this->payment_terms = $this->supplier->payment_terms ?? '';
        $this->spouse_name = $this->supplier->spouse_name ?? '';
        $this->supplier_since = $this->supplier->supplier_since ?? '';
        $this->contacts_birthday = $this->supplier->contacts_birthday ?? '';
        $this->website = $this->supplier->website;
        $this->name_on_cheque = $this->supplier->name_on_cheque;
        $this->tax_code = $this->supplier->tax_code;
        $this->business_number = $this->supplier->business_number ?? '';
        $this->bank_id = $this->supplier?->bank_id ?? -1;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
        ];
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $this->supplier->name = $this->name ?? '';
            $this->supplier->contact_person = $this->contact_person ?? '';
            $this->supplier->phone_number = $this->phone_number ?? '';
            $this->supplier->email = $this->email ?? '';
            $this->supplier->country_id = $this->country_id ?? 119;
            $this->supplier->address = $this->address ?? '';
            $this->supplier->vat_number = $this->vat_number ?? '';
            $this->supplier->is_tax_exempted = $this->is_tax_exempted ?? 0;
            $this->supplier->bank_id = $this->bank_id ?? null;
            $this->supplier->branch_id = $this->branch_id ?? null;
            $this->supplier->account_name = $this->account_name ?? '';
            $this->supplier->account_number = $this->account_number ?? '';
            $this->supplier->notes = $this->notes ?? '';
            $this->supplier->supplier_type = $this->supplier_type ?? 'Supplies';
            $this->supplier->currency = $this->currency ?? '';
            $this->supplier->company_name = $this->company_name ?? '';
            $this->supplier->billed_from = $this->billed_from ?? '';
            $this->supplier->shipped_to = $this->shipped_to ?? '';
            $this->supplier->billing_rate_level = $this->billing_rate_level ?? '';
            $this->supplier->payment_terms = $this->payment_terms ?? '';
            $this->supplier->spouse_name = $this->spouse_name ?? '';
            $this->supplier->supplier_since = $this->supplier_since ?? null;
            $this->supplier->contacts_birthday = $this->contacts_birthday ?? '';
            $this->supplier->website = $this->website ?? '';
            $this->supplier->name_on_cheque = $this->name_on_cheque ?? '';
            $this->supplier->credit_limit = $this->credit_limit ?? null;
            $this->supplier->tax_code = $this->tax_code ?? '';
            $this->supplier->business_number = $this->business_number ?? '';
            $this->supplier->save();

            $openPeriod = FinancialPeriod::where('status', 'open')->first();

            if ($openPeriod && $this->opening_balance > 0) {

                if ($openPeriod->start <= $this->opening_balance_date && $this->opening_balance_date <= $openPeriod->end) {
                    $journal_data = [];
                    $note = 'Supplier-'.$this->supplier->id.'-Account Opening Balance';
                    $journal = ManualJournal::where('notes', 'LIKE', '%'.$note.'%')->first();
                    if ($journal) {
                        // remove previous transactions
                        Transaction::where(['transaction_reference' => $journal->id, 'note' => $journal->notes])->delete();

                        $expense = Expense::where('notes', $journal->notes)->first();

                        if ($expense) {
                            $expense->update([
                                'date' => $this->opening_balance_date,
                                'due_date' => $this->opening_balance_date,
                                'amount' => $this->opening_balance,
                                'notes' => $note,
                            ]);
                        }

                        // recognise expense
                        if ($this->supplier->account_id) {
                            $journal->update([
                                'date' => $this->opening_balance_date,
                                'notes' => $note,
                                'total_debit' => $this->opening_balance,
                                'total_credit' => $this->opening_balance,
                                'user_id' => auth()->user()->id,
                            ]);

                            $account = Account::where('system', 'payable')->first(['id']);
                            $journal_data = array_replace($journal->toArray(), [
                                'open_balance' => $this->opening_balance,
                                'account_id' => $account->id,
                                'supplier_id' => $this->supplier->id,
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
                        // unrecognised expense
                        $count = Expense::withTrashed()->count();
                        $rno = $count + 1;
                        $eno = 'EXP'.$rno;
                        $expense = Expense::create([
                            'reference_number' => $eno,
                            'reference_type' => 'opening_balance',
                            'document_reference_number' => 'opening_balance',
                            'date' => $this->opening_balance_date,
                            'supplier_id' => $this->supplier->id,
                            'amount' => $this->opening_balance,
                            'due_date' => $this->opening_balance_date,
                            'notes' => $note,
                            'user_id' => auth()->user()->id,
                        ]);

                        if ($this->supplier->account_id) {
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

                            // Needs review for system type

                            $creditor_account = Account::where('system', 'payable')->first(['id']);
                            foreach ([1, 2] as $v) {
                                $manualJournalItemData = [
                                    'manual_journal_id' => $manualJournal->id,
                                    'account_id' => $creditor_account->id,
                                ];
                                if ($v == 1) {
                                    $manualJournalItemData['credit'] = $this->opening_balance;
                                } else {
                                    $balance_account = Account::where('system', 'retained_earning')->first(['id']);
                                    $manualJournalItemData['account_id'] = $balance_account->id;
                                    $manualJournalItemData['debit'] = $this->opening_balance;
                                }
                                ManualJournalItem::create($manualJournalItemData);
                            }

                            //Acounting
                            $transactionData = array_replace($manualJournal->toArray(), [
                                'open_balance' => $this->opening_balance,
                                'account_id' => $creditor_account->id,
                                'supplier_id' => $this->supplier->id,
                            ]);

                            $this->post_transaction((object) $transactionData);
                            // }
                        }
                    }
                    /**accounting */
                    if ($journal_data) {
                        $this->post_transaction((object) $journal_data);
                    }
                } else {
                    return redirect()->back()->with('message.danger', 'The opening balance date does not fall in an open financial period.');
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            throw $th;
        }

        return redirect()->route('suppliers.index')->with('message.success', 'Supplier has beeen updated successfully');
    }

    public function render()
    {
        return view('livewire.supplier.edit-supplier');
    }

    public function updated($index)
    {
        $this->branches = BankBranch::where('bank_id', $this->bank_id)->get();
    }

    public function post_transaction($result)
    {
        // Credit Accounts Payable (Creditor)
        $transactionCategory = TransactionCategory::where('code', 'journal_entry')->first(['id', 'code']);
        $count = Transaction::withTrashed()->count();
        $rno = $count + 1;
        $tno = 'TR'.$rno;

        $cr_data = [
            'reference_number' => $tno,
            'account_id' => $result->account_id,
            'transaction_category_id' => $transactionCategory->id,
            'credit' => $this->opening_balance,
            'transaction_date' => $result->date,
            'transaction_type' => $transactionCategory->code,
            'transaction_reference' => $result->id,
            'user_id' => auth()->user()->id,
            'note' => $result->notes,
            'supplier_id' => $result->supplier_id,

        ];
        Transaction::create($cr_data);

        // Debit Retained Earning (Equity)
        unset($cr_data['credit']);
        // Needs Review for system type

        $account = Account::where('system', 'retained_earning')->first(['id']);
        $dr_data = array_replace($cr_data, [
            'account_id' => $account->id,
            'debit' => $this->opening_balance,
            'supplier_id' => $result->supplier_id,
        ]);
        Transaction::create($dr_data);

        // aggregate_account_transactions();
    }

    public function importExcel()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new SuppliersImport, $this->file->path());

        session()->flash('message', 'Suppliers imported successfully');

        return redirect()->route('suppliers.index');
    }
}
