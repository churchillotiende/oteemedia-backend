<?php

namespace App\Livewire\ExpensePayments;

use App\Models\Account;
use App\Models\Donor;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpensePayment;
use App\Models\Media;
use App\Models\Mediable;
use App\Models\Supplier;
use App\Services\Shared\FinancialPeriodService;
use App\Services\Shared\TransactionService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Storage;
use Str;

class EditExpensePayment extends Component
{
    use WithFileUploads;

    public ?ExpensePayment $expensePayment;

    public $suppliers;

    public $employees;

    public $expenses;

    public $accounts;

    public $reference_number;

    public $expense_id;

    public $date;

    public $payment_mode;

    public $amount;

    public $reference;

    public $account_id;

    public $notes;

    public $payment_type;

    public ?bool $requires_declaration;

    public bool $showDeclarationForm;

    public $employee_id;

    public $declaration_date;

    public $donors = [];

    public $expense_accounts = [];

    public $donor_id;

    public ?int $supplier_id = 0;

    public $expense_account;

    public ?array $fields;

    public ?array $media;

    public ?string $cheque_number;

    public ?int $max_size = 1024 * 256;

    public function new_media(): array
    {
        return ['id' => null, 'current_path' => null, 'path' => null, 'name' => '', 'uuid' => strval(Str::uuid())];
    }

    public function mount(?int $id = null): void
    {
        $this->expensePayment = $id ? ExpensePayment::findOrFail($id) : new ExpensePayment;
        $this->suppliers = Supplier::all();
        $this->expenses = Expense::all();
        $this->accounts = Account::query()
            ->whereIn('account_type', ['Bank', 'Cash'])
            ->select('id', 'name')
            ->get();
        $this->employees = Employee::all();
        $this->donors = Donor::all();
        $this->expense_accounts = Account::query()
            // ->whereIn('account_type', ['Expense', 'Other Current Asset', 'Accounts Receivable', 'Current Asset'])
            ->get();

        $this->reference_number = $this->expensePayment->reference_number;
        $this->expense_id = $this->expensePayment->expense_id;
        $this->date = $this->expensePayment->date;
        $this->payment_mode = $this->expensePayment->payment_mode;
        $this->amount = $this->expensePayment->amount;
        $this->reference = $this->expensePayment->reference;
        $this->account_id = $this->expensePayment->account_id;
        $this->notes = $this->expensePayment->notes;
        $this->donor_id = $this->expensePayment->donor_id;
        $this->expense_account = $this->expensePayment->expense_account;
        $this->requires_declaration = (bool) $this->expensePayment->requires_declaration;

        $this->showDeclarationForm = $this->requires_declaration ? true : false;

        $this->employee_id = $this->expensePayment->employee_id;
        $this->declaration_date = $this->expensePayment->declaration_date;
        $this->cheque_number = $this->expensePayment->cheque_number;

        $this->media =
            count($this->expensePayment->mediables) > 0
            ? $this->expensePayment->mediables->map(fn (Mediable $mediable) => [
                'id' => $mediable->id,
                'uuid' => strval(Str::uuid()),
                'name' => $mediable->media->name,
                'current_path' => $mediable->media->path,
                'path' => null,
            ])->toArray() : [$this->new_media()];
    }

    public function rules(): array
    {
        // Fetch the bank account balance
        $bankAccount = Account::query()->findOrFail($this->account_id);

        $balance = $this->amount;

        return [
            'expense_id' => 'required|integer',
            'date' => 'required|date',
            'payment_mode' => 'required|string',
            'amount' => [
                'required',
                'numeric',
                'max:'.$balance,
                'max:'.$bankAccount->opening_balance,
            ],
            'account_id' => 'required|integer',
            'requires_declaration' => 'nullable|boolean',
            'employee_id' => 'required_if:requires_declaration, true',
            'cheque_number' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'expense_id.required' => 'This field is required',
            'date.required' => 'This field is required',
            'payment_mode.required' => 'This field is required',
            'amount.required' => 'This field is required',
            // 'reference.required' => 'This field is required',
            // 'reference.unique' => 'This record already exists.',
            'account_id.required' => 'This field is required',
            'employee_id.required_if' => 'This field is required if declaration is required.',
            'reference.required_if' => 'This field is required if declaration is not needed.',
        ];
    }

    public function submit()
    {
        $financialPeriodService = app(FinancialPeriodService::class);
        $transactionService = app(TransactionService::class);
        $this->validate();
        $count = ExpensePayment::withTrashed()->count();
        $rno = $count + 1;
        $this->reference_number = 'EP'.$rno;
        try {
            DB::beginTransaction();
            $this->expensePayment->reference_number = $this->reference_number;
            $this->expensePayment->expense_id = $this->expense_id;
            $this->expensePayment->date = $this->date;
            $this->expensePayment->payment_mode = $this->payment_mode;
            $this->expensePayment->amount = $this->amount;
            $this->expensePayment->reference = $this->requires_declaration ? 'Declared' : 'Undeclared';
            $this->expensePayment->account_id = $this->account_id;
            $this->expensePayment->notes = $this->notes;
            $this->expensePayment->donor_id = $this->donor_id;
            $this->expensePayment->requires_declaration = $this->requires_declaration;
            $this->expensePayment->employee_id = $this->employee_id;
            $this->expensePayment->declaration_date = $this->declaration_date;
            $this->expensePayment->expense_account = $this->expense_account;
            $this->expensePayment->cheque_number = $this->cheque_number;
            $this->expensePayment->user_id = auth()->user()->id;
            $this->expensePayment->save();

            $added_media = [];
            foreach ($this->media as $field) {
                $old_path = $field['current_path'];

                /** @var Mediable $mediable */
                $mediable = $field['id']
                    ? Mediable::query()->findOrFail($field['id'])
                    : new Mediable;

                $media = $mediable->media ?? new Media;
                $media->name = $field['name'];
                $media->path = $field['path']?->store('/public/media/files') ?? $old_path;
                $media->save();

                $mediable->media_id = $media->id;
                $mediable->mediable_id = $this->expensePayment->id;
                $mediable->mediable_type = ExpensePayment::class;
                $mediable->save();

                // If the existing image as been replaced, delete it
                if (! empty($old_path) && $media->path != $old_path) {
                    Storage::delete($old_path);
                }

                $added_media[] = $mediable->id;
            }

            // To also delete the media through model events
            Mediable::query()
                ->where('mediable_type', ExpensePayment::class)
                ->where('mediable_id', $this->expensePayment->id)
                ->whereNotIn('id', $added_media)
                ->get()
                ->each
                ->delete();

            if ($financialPeriodService->isDateInOpenPeriod($this->date)) {
                $transactionService->postTransaction($this->expensePayment, $this->account_id, $this->expense_account, $this->expensePayment->amount, 'expense', $this->supplier_id, $approved_by = null, $donorId = null, $projectId = null, $sub_project_id = null, $type = null, $description = null, $name = null, $class = null, $currency_conversion_rate_id = null, $system_code_id = null);
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('expenses-payments.index')->with('message.success', 'Payment added successfully!');
    }

    public function render()
    {
        return view('livewire.expense-payments.edit-expense-payment');
    }

    public function updated($property)
    {
        if ($property == 'expense_id') {
            $expense = Expense::where('id', $this->expense_id)->first();

            if ($expense == null) {
                $this->amount = 0;
            } else {
                $this->amount = $expense->amount - $expense->paid();
                $this->date = $expense->date;
                $this->reference = $expense->document_reference_number;
            }
        }
        if ($property == 'requires_declaration') {
            $this->showDeclarationForm = $this->requires_declaration;
        }
    }

    public function addField()
    {
        $this->fields[] = ['id' => null, 'account_code' => '', 'account_name' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id)
    {
        array_splice($this->fields, $id, 1);
    }

    public function addMedia(): void
    {
        $this->media[] = $this->new_media();
    }

    public function removeMedia(int $id): void
    {
        array_splice($this->media, $id, 1);
    }
}
