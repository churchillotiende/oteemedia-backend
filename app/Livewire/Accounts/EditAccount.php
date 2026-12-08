<?php

namespace App\Livewire\Accounts;

use App\Imports\Accounts\ChartOfAccounts;
use App\Models\Account;
use App\Models\AccountType;
use App\Models\Deposit;
use App\Models\FinancialPeriod;
use App\Models\ManualJournal;
use App\Models\ManualJournalItem;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Excel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditAccount extends Component
{
    use WithFileUploads;

    public $accountTypes;

    public ?Account $account;

    public $number;

    public $name;

    public $code;

    public $account_type;

    public $note;

    public $account_type_id;

    public $category_id;

    public $opening_balance;

    public $opening_balance_date;

    public $is_manual_journal;

    public $debit;

    public $credit;

    public $file;

    public $rates;

    public $conversion_rate_id;

    public function mount(?int $id = null): void
    {
        $this->account = $id ? Account::findOrFail($id) : new Account;
        $this->accountTypes = AccountType::all();

        $this->number = $this->account->number;
        $this->code = $this->account->code;
        $this->name = $this->account->name;
        $this->account_type = $this->account->account_type;
        $this->note = $this->account->note;
        $this->account_type_id = $this->account->account_type_id;
        $this->category_id = $this->account->category_id;
        $this->opening_balance = $this->account->opening_balance;
        $this->opening_balance_date = $this->account->opening_balance_date;
        $this->is_manual_journal = $this->account->is_manual_journal;
        $this->debit = $this->account->debit;
        $this->credit = $this->account->credit;
        $this->rates = CurrencyConversionRate::get();
        $this->conversion_rate_id = $this->account->currency_conversion_rate_id ?? -1;
    }

    public function rules(): array
    {
        return [
            'account_type_id' => 'required|integer',
            'name' => 'required|string',
            // 'is_manual_journal' => 'required|numeric',
            'opening_balance' => 'required|numeric',
            'opening_balance_date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'account_type_id.required' => 'This field is required',
            'name.required' => 'This field is required',
            // 'is_manual_journal.required' => 'This field is required',
            'opening_balance.required' => 'This field is required',
            'opening_balance.numeric' => 'This field should be a number.',
            'opening_balance_date.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();

        $this->account_type = AccountType::where('id', $this->account_type_id)->first();

        // $number = Account::where('account_type_id', $this->account_type_id)->max('number');
        $number = Account::max('number');
        $this->number = $number + 1;
        try {
            DB::beginTransaction();
            $this->account->number ??= $this->number;
            $this->account->name = $this->name;
            $this->account->code = $this->code;
            $this->account->account_type = $this->account_type->name;
            $this->account->note = $this->note;
            $this->account->account_type_id = $this->account_type_id;
            $this->account->category_id = 1;
            $this->account->opening_balance = $this->opening_balance;
            $this->account->opening_balance_date = $this->opening_balance_date;
            $this->account->is_manual_journal = false;
            $this->account->currency_conversion_rate_id = $this->conversion_rate_id;
            // $this->account->credit = $this->credit;
            $this->account->save();

            if ($this->opening_balance > 0) {
                $openPeriod = FinancialPeriod::where('status', 'open')->first();
                // Check if $openPeriod is null
                if (is_null($openPeriod)) {
                    // Handle the case where no open financial period exists
                    return redirect()->back()->with('error', 'No open financial period found.');
                }
                if ($openPeriod->start <= $this->opening_balance_date && $this->opening_balance_date <= $openPeriod->end) {
                    $seco_account = Account::where('system', 'retained_earning')->first();

                    $count = Transaction::withTrashed()->count();
                    $rno = $count + 1;
                    $tno = 'TR'.$rno;

                    $note = $this->account->name.' Account Opening Balance of '.$this->opening_balance;
                    $data = [
                        'date' => $this->opening_balance_date,
                        'note' => $note,
                        'user_id' => auth()->user()->id,
                    ];

                    $entry_type = 'dr';

                    //   $account_type = AccountType::find($result->account_type_id);
                    $account_type = AccountType::where('id', $this->account->account_type_id)->first();
                    // debit Bank and credit Retained Earnings
                    if ($account_type->slug == 'bank') {
                        $pri_tr = Transactioncategory::where('code', 'deposit')->first(['id', 'code']);
                        $data = $data + [
                            'account_id' => $this->account->id,
                            'amount' => $this->opening_balance,
                            'transaction_reference' => $tno,
                            'from_account_id' => $seco_account->id,
                        ];
                        $deposit = Deposit::create($data);

                        // transaction
                        double_entry($tno, $this->account->id, $seco_account->id, $this->opening_balance_date, $this->opening_balance, $entry_type, $pri_tr->id, $deposit->user_id, $pri_tr->code, $note);
                    } else {
                        // debit asset Account and credit Retained Earning
                        $pri_tr = TransactionCategory::where('code', 'journal_entry')->first(['id', 'code']);

                        $count = ManualJournal::withTrashed()->count();
                        $rno = $count + 1;
                        $mj = 'MJ'.$rno;

                        // $data = $data + [
                        //     'reference_number' => $mj,
                        //     'debit_ttl' => $this->opening_balance,
                        //     'credit_ttl' =>  $this->opening_balance
                        // ];

                        $manualJournal = ManualJournal::create([
                            'date' => $this->opening_balance_date,
                            'notes' => $note,
                            'user_id' => auth()->user()->id,
                            'reference_number' => $mj,
                            'total_debit' => $this->opening_balance,
                            'total_credit' => $this->opening_balance,
                        ]);

                        foreach ([1, 2] as $v) {
                            $item_data = [
                                'manual_journal_id' => $manualJournal->id,
                                'account_id' => $this->account->id,
                            ];
                            if ($v == 1) {
                                $item_data['debit'] = $this->opening_balance;
                            } else {
                                $item_data['credit'] = $this->opening_balance;
                            }
                            ManualJournalItem::create($item_data);
                        }

                        // credit liability Account and debit Retained Earning
                        if (in_array($account_type->slug, ['other_current_liability', 'long_term_liability', 'equity'])) {
                            $entry_type = 'cr';
                        }

                        // transaction
                        double_entry($mj, $this->account->id, $seco_account->id, $this->opening_balance_date, $this->opening_balance, $entry_type, $pri_tr->id, $manualJournal->user_id, $pri_tr->code, $note);
                    }
                } else {
                    return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            throw $th;
        }

        return redirect()->route('accounts.index')->with('message.success', 'Account added successfully!');
    }

    public function render()
    {
        return view('livewire.accounts.edit-account');
    }

    public function import()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new ChartOfAccounts, $this->file->path());

        return redirect()->route('accounts.index')->with('message.success', 'Accounts added successfully!');
    }
}
