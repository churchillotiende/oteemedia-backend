<?php

namespace App\Livewire\Expenses;

use App\Models\Account;
use App\Models\Donor;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpensePayment;
use App\Models\Mediable;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use App\Services\Shared\FinancialPeriodService;
use App\Services\Shared\TransactionService;
use DB;
use Illuminate\Support\Collection;
use Livewire\Component;
use Storage;

class ViewExpense extends Component
{
    public ?Expense $expense;

    public ?Collection $donors;

    public ?Collection $employees;

    public ?Collection $expense_accounts;

    public ?Collection $accounts;

    public ?array $media;

    public ?string $expenseId;

    public $amount;

    public ?int $accountId;

    public ?string $cheque_number;

    public ?int $bank_account_id;

    public ?int $debitaccountId;

    public ?string $reference_number;

    public ?Collection $bankAccounts;

    public ?int $donor_id;

    public ?string $payment_date;

    public ?string $payment_method;

    public ?string $notes;

    public ?string $status = 'Pending';

    public $sub_project_id;

    public ?int $project_id;

    public ?Collection $projects;

    public ?Collection $subProjects;

    public ?int $approved_by = null;

    public ?array $types;

    public ?string $type;

    public ?Collection $conversionRates;

    public ?int $currency_conversion_rate_id;

    public ?string $class;

    public ?string $name;

    public ?int $system_code_id;

    public ?Collection $codes;

    public function mount($id)
    {
        $this->expense = Expense::findOrFail($id);
        $this->expenseId = 'EXP'.$this->expense->id;

        $this->media = $this->expense->mediables
            ->map(
                fn (Mediable $mediable) => (object) [
                    'id' => $mediable->id,
                    'name' => $mediable->media->name,
                    'path' => Storage::url($mediable->media->path),
                ],
            )
            ->toArray();

        $this->accounts = Account::query()
            ->whereIn('account_type', ['Bank', 'Cash'])
            ->select('id', 'name')
            ->get();

        $this->employees = Employee::all();
        $this->donors = Donor::query()->select('id', 'name')
            ->whereHas('transactions')
            ->get();
        $this->expense_accounts = Account::query()->get();

        $this->debitaccountId = -1;
        $this->accountId = -1;
        $this->amount = $this->expense->amount - $this->expense->paid();
        $this->notes = '';
        $this->donor_id = $this->expense->donor_id ?? -1;
        $this->project_id = $this->expense->project_id ?? -1;
        $this->sub_project_id = $this->expense->sub_project_id;
        $this->projects = Project::query()->select('id', 'name')->get();
        $this->subProjects = SubProject::query()->select('id', 'name')->get();
        $this->approved_by = null;
        $this->currency_conversion_rate_id = $this->expense->currency_conversion_rate_id ?? -1;
        $this->name = $this->expense->name ?? '';
        $this->class = $this->expense->class;
        $this->type = $this->expense->type ?? '';
        $this->system_code_id = $this->expense->system_code_id ?? -1;
        $this->getDetails();
    }

    public function render()
    {
        return view('livewire.expenses.view-expense');
    }

    public function getDetails()
    {
        $types = [
            'Cheque',
            'Deposit',
        ];

        $this->types = $types;
        $conversionRates = CurrencyConversionRate::query()
            ->select('currency_from', 'currency_from', 'conversion_rate', 'id')
            ->get();

        $this->conversionRates = $conversionRates;
        $codes = SystemCode::query()->get();
        $this->codes = $codes;

    }

    public function rules()
    {
        $bankAccount = Account::query()->find($this->accountId);

        $balance = $this->expense->amount - $this->expense->paid();

        return [
            'amount' => ['required', 'numeric', 'max:'.$balance, 'max:'.$bankAccount?->opening_balance],
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'donor_id' => 'required|integer',
            'approved_by' => 'nullable|integer',
        ];
    }

    public function payExpense()
    {
        $this->validate();
        $financialPeriodService = app(FinancialPeriodService::class);
        $transactionService = app(TransactionService::class);
        $count = ExpensePayment::withTrashed()->count();
        $rno = $count + 1;
        $this->reference_number = 'EP'.$rno;
        try {
            DB::beginTransaction();

            $result = $this->expense->expensePayments()->create([
                'reference_number' => $this->reference_number,
                'expense_id' => $this->expense->id,
                'date' => $this->payment_date,
                'payment_mode' => $this->payment_method,
                'amount' => $this->amount,
                'account_id' => $this->accountId,
                'notes' => $this->notes,
                'donor_id ' => $this->donor_id,
                'project_id' => $this->project_id,
                'sub_project_id' => $this->sub_project_id ? $this->sub_project_id : null,
                'expense_account' => $this->debitaccountId,
                'cheque_number' => 'CHQ0'.$rno,
                'user_id' => auth()->user()->id,
            ]);

            if ($financialPeriodService->isDateInOpenPeriod($this->payment_date)) {
                $transactionService->postTransaction($result, $this->accountId, $this->debitaccountId, $this->amount, 'expense', $this->expense?->supplier?->id, $this->approved_by, $this->donor_id, $this->project_id >= 1 ? $this->project_id : null, $this->sub_project_id >= 1 ? $this->sub_project_id : null, $this->type,
                    $this->notes,
                    $this->name,
                    $this->class,
                    $this->currency_conversion_rate_id, $this->system_code_id);
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            $balance = floatval($this->expense->amount - $this->expense->paid());

            if ($this->expense->paid() >= $balance) {
                Expense::where('id', $this->expense->id)->update([
                    'status' => 'PAID',
                ]);
            }

            if ($this->expense->paid() < $balance) {
                Expense::where('id', $this->expense->id)->update([
                    'status' => 'PARTIALY-PAID',
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            throw $e;
        }

        return redirect()->route('expenses-payments.index')->with('message.success', 'Payment added successfully!');
    }
}
