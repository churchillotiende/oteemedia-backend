<?php

namespace App\Livewire\ManualJournals;

use App\Exports\ManualJournalEntries;
use App\Models\Account;
use App\Models\BankAccount;
use App\Models\FinancialPeriod;
use App\Models\ManualJournal;
use App\Models\ManualJournalItem;
use App\Models\ManualJournals\ManualJournalBankAccountItem;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class EditManualJournal extends Component
{
    use WithFileUploads;

    public ?ManualJournal $manualJournal;

    public $notes;

    public $date;

    public $reference_number;

    public $accounts;

    public $total_debit = 0;

    public $total_credit = 0;

    public $total_bank_debit = 0;

    public $total_bank_credit = 0;

    public ?float $totalBankAcountCredit;

    public ?float $totalBankAcountDebit;

    public $fields = [];

    public $bankFields = [];

    public $isVisible = true;

    public Collection $bankAccounts;

    public $file;

    // public $isDebitVisible = [];
    // public $isCreditVisible = [];

    public function mount(?int $id = null)
    {
        $this->manualJournal = $id ? ManualJournal::findOrFail($id) : new ManualJournal;
        $this->notes = $this->manualJournal->notes;
        $this->reference_number = $this->manualJournal->reference_number;
        $this->date = $this->manualJournal->date;
        $this->total_debit = $this->manualJournal->total_debit;
        $this->total_credit = $this->manualJournal->total_credit;
        $this->total_bank_debit = $this->manualJournal->total_bank_debit;
        $this->total_bank_credit = $this->manualJournal->total_bank_credit;
        $this->accounts = Account::all();
        $this->bankAccounts = BankAccount::query()->select('id', 'account_name')->get();

        $new_field = [['id' => null, 'account_id' => null, 'debit' => 0, 'credit' => 0, 'uuid' => strval(\Str::uuid())]];
        $new_bank_field = [['id' => null, 'bank_account_id' => null, 'debit' => 0, 'credit' => 0, 'uuid' => strval(\Str::uuid())]];

        $this->fields =
            count($this->manualJournal->items) > 0
                ? $this->manualJournal->items
                    ->map(
                        fn (ManualJournalItem $item) => [
                            'id' => $item->id,
                            'account_id' => $item->account_id,
                            'debit' => $item->debit,
                            'credit' => $item->credit,
                            'uuid' => strval(\Str::uuid()),
                        ],
                    )
                    ->toArray()
                : $new_field;

        $this->bankFields =
            count($this->manualJournal->bankAccountItems) > 0
                ? $this->manualJournal->bankAccountItems
                    ->map(
                        fn (ManualJournalBankAccountItem $item) => [
                            'id' => $item->id,
                            'bank_account_id' => $item->bank_account_id,
                            'debit' => $item->debit,
                            'crefit' => $item->credit,
                            'uuid' => strval(\Str::uuid()),
                        ],
                    )
                    ->toArray()
                : $new_bank_field;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'notes' => 'required|string',
            'total_credit' => 'required',
            'total_debit' => 'required',
            'total_bank_credit' => 'required',
            'total_bank_debit' => 'required',
            'fields' => 'required|array',
            'fields.*.account_id' => 'required|numeric',
            'fields.*.debit' => 'required|numeric|',
            'fields.*.credit' => 'required|numeric',
            'bankFields' => 'required|array',
            'bankFields.*.account_id' => 'required|numeric',
            'bankFields.*.debit' => 'required|numeric|',
            'bankFields.*.credit' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'date' => 'This field is required',
            'note' => 'This field is required',
            'total_credit.same' => 'Total credit must be equal to total debit',
            'total_debit.same' => 'Total debit must be equal to total credit',
            'fields.*.account_id.required' => 'The field is required',
            'fields.*.debit.required' => 'This field is required',
            'fields.*.credit.required' => 'This field is required',
            'bankFields.*.account_id.required' => 'The field is required',
            'bankFields.*.debit.required' => 'This field is required',
            'bankFields.*.credit.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        // Validate input data
        // $this->validate();

        try {
            DB::beginTransaction();

            $count = ManualJournal::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'MJ'.$rno;

            // Set manual journal fields
            $this->manualJournal->reference_number ??= $this->reference_number;
            $this->manualJournal->date = $this->date;
            $this->manualJournal->notes = $this->notes;
            $this->manualJournal->total_debit = $this->total_debit;
            $this->manualJournal->total_credit = $this->total_credit;
            $this->manualJournal->total_bank_debit = $this->total_bank_debit;
            $this->manualJournal->total_bank_credit = $this->total_bank_credit;
            $this->manualJournal->user_id = auth()->user()->id;
            $this->manualJournal->save();

            // Delete existing journal items before recreating them
            $this->manualJournal->items()->delete();
            $this->manualJournal->items()->createMany($this->fields);

            $this->manualJournal->bankAccountItems()->delete();
            $this->manualJournal->bankAccountItems()->createMany($this->bankFields);

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                $this->post_transaction($this->manualJournal);
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('transactions')->with('message.success', 'Manual Journal added successfully!');
    }

    public function post_transaction($result)
    {
        $tr_category = TransactionCategory::where('code', 'journal_entry')->first(['id', 'code']);
        $count = Transaction::withTrashed()->count();
        $tno = 'MJ'.($count + 1);

        $data = [
            'reference_number' => $tno,
            'transaction_category_id' => $tr_category->id,
            'transaction_date' => $result->date,
            'transaction_type' => $tr_category->code,
            'transaction_reference' => $result->id,
            'user_id' => auth()->user()->id,
        ];

        $tr_data = [];
        // Process items from $result->items
        foreach ($result->items as $item) {
            $accountId = $item->account_id;

            // Skip if account_id is null
            if ($accountId === null) {
                continue;
            }

            // Add debit or credit entry based on the item's values
            if ($item->debit > 0) {
                $tr_data[] = $data + [
                    'account_id' => $accountId,
                    'debit' => $item->debit,
                    'credit' => 0, // Ensure credit is zero for a debit entry
                ];
            }
            if ($item->credit > 0) {
                $tr_data[] = $data + [
                    'account_id' => $accountId,
                    'debit' => 0, // Ensure debit is zero for a credit entry
                    'credit' => $item->credit,
                ];
            }
        }

        // Process items from $result->bankAccountItems
        foreach ($result->bankAccountItems as $item) {
            $accountId = $item->bank_account_id;

            // Skip if bank_account_id is null
            if ($accountId === null) {
                continue;
            }

            // Add debit or credit entry based on the item's values
            if ($item->debit > 0) {
                $tr_data[] = $data + [
                    'account_id' => $accountId,
                    'debit' => $item->debit,
                    'credit' => 0, // Ensure credit is zero for a debit entry
                ];
            }
            if ($item->credit > 0) {
                $tr_data[] = $data + [
                    'account_id' => $accountId,
                    'debit' => 0, // Ensure debit is zero for a credit entry
                    'credit' => $item->credit,
                ];
            }
        }

        // Upsert transactions to prevent duplicates
        Transaction::upsert($tr_data, ['reference_number'], ['transaction_date', 'transaction_type', 'transaction_reference', 'user_id', 'account_id', 'debit', 'credit']);
    }

    public function render()
    {
        return view('livewire.manual-journals.edit-manual-journal');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'account_id' => null, 'debit' => 0, 'credit' => 0, 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }

    public function addBankField(): void
    {
        $this->bankFields[] = ['id' => null, 'bank_account_id' => null, 'debit' => 0, 'credit' => 0, 'uuid' => strval(\Str::uuid())];
    }

    public function removeBankField(int $id): void
    {
        array_splice($this->bankFields, $id, 1);
    }

    private function calculateTotals()
    {
        $this->total_credit = array_sum(array_column($this->fields, 'credit'));
        $this->total_debit = array_sum(array_column($this->fields, 'debit'));
    }

    private function calculateBankTotals()
    {
        $this->total_bank_credit = array_sum(array_column($this->bankFields, 'credit'));
        $this->total_bank_debit = array_sum(array_column($this->bankFields, 'debit'));
    }

    public function updated($property)
    {
        if (preg_match("/^fields\.(\d+)\.[a-zA-Z]+$/", $property, $matches)) {
            $index = $matches[1];
            $parts = explode('.', $property);

            // if ($parts[2] == 'debit') {
            //     $this->fields[$index]['credit'] = 0;
            // }
            // if ($parts[2] == 'credit') {
            //     $this->fields[$index]['debit'] = 0;
            // }
        }

        // $debit = [];
        // $credit = [];
        // foreach ($this->fields as $field) {
        //     array_push($debit, $field['debit'] ?? 0);
        //     array_push($credit, $field['credit'] ?? 0);
        // }
        // $this->total_credit = array_sum($credit);
        // $this->total_debit = array_sum($debit);
        $this->calculateTotals();
        $this->calculateBankTotals();
    }

    public function import()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new ManualJournalEntries, $this->file->path());

        session()->flash('message', 'Jounal Entries imported successfully.');

        return redirect()->route('transactions');
    }
}
