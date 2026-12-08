<?php

namespace App\Livewire\Accounts;

use App\Models\Account;
use App\Models\Accounts\OtherIncome;
use App\Models\Donor;
use App\Models\FinancialPeriod;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use App\Models\Transaction;
use App\Services\Shared\CurrencyConversionService;
use App\Services\Shared\TransactionService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditOtherIncome extends Component
{
    public $donors = [];

    public $projects = [];

    public $accounts = [];

    public $bank_accounts = [];

    public $reference_number;

    public $donor_id;

    public $project_id;

    public $date;

    public $notes;

    public $amount;

    public $otherIncome;

    public $account_id;

    public $bank_account_id;

    public ?string $title;

    public ?Collection $subProjects;

    public ?int $sub_project_id = null;

    public ?array $types;

    public ?string $type;

    public ?Collection $conversionRates;

    public ?int $currency_conversion_rate_id;

    public ?string $class;

    public ?Collection $codes;

    public ?int $system_code_id;

    public function mount(?int $id = null): void
    {
        $this->otherIncome = $id ? OtherIncome::findOrFail($id) : new OtherIncome;
        $this->donors = Donor::all();
        $this->bank_accounts = Account::query()
            ->whereIn('account_type', ['Cash', 'Bank'])
            ->select('id', 'name')
            ->get();

        $this->projects = Project::query()->select('name', 'id')->get();
        $this->subProjects = SubProject::query()->select('name', 'id')->get();
        $this->accounts = Account::query()
            ->whereIn('account_type', ['Income', 'Equity'])->get();
        $this->donor_id = $this->otherIncome->donor_id;
        $this->project_id = $this->otherIncome->project_id;
        $this->sub_project_id = $this->otherIncome->sub_project_id ?? -1;
        $this->date = $this->otherIncome->date;
        $this->notes = $this->otherIncome->notes;
        $this->amount = $this->otherIncome->amount;
        $this->account_id = $this->otherIncome->account_id;
        $this->bank_account_id = $this->otherIncome->bank_account_id;
        $this->title = $this->otherIncome->title;
        $this->type = $this->otherIncome->type ?? '';
        $this->currency_conversion_rate_id = $this->otherIncome->currency_conversion_rate_id ?? -1;
        $this->system_code_id = $this->otherIncome->system_code_id ?? -1;
        $this->class = $this->otherIncome->class ?? '';
        $this->getDetails();
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'amount' => 'required|numeric',
            // 'project_id' => 'nullable|integer',
            'account_id' => 'required|integer',
            'notes' => 'nullable|string',
            'bank_account_id' => 'required|integer',
            'title' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'This field is required',
            'amount.required' => 'This field is required',
            'account_id.required' => 'This field is required',
            'bank_account_id.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $count = otherIncome::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'INCN0'.$rno;
            $this->otherIncome->reference_number ??= $this->reference_number;
            $this->otherIncome->donor_id = $this->donor_id;
            $this->otherIncome->project_id = $this->project_id;
            $this->otherIncome->date = $this->date;
            $this->otherIncome->notes = $this->notes;
            $this->creditAccount($this->otherIncome);
            $this->debitBankAccount($this->otherIncome);
            $this->otherIncome->amount = $this->amount;
            $this->otherIncome->account_id = $this->account_id;
            $this->otherIncome->bank_account_id = $this->bank_account_id;
            $this->otherIncome->title = $this->title;
            $this->otherIncome->sub_project_id = $this->sub_project_id >= 1 ? $this->sub_project_id : null;
            $this->otherIncome->currency_conversion_rate_id = $this->currency_conversion_rate_id != -1 ? $this->currency_conversion_rate_id : null;
            $this->otherIncome->type = $this->type;
            $this->otherIncome->class = $this->class ? $this->class : '';
            $this->otherIncome->system_code_id = $this->system_code_id != -1 ? $this->system_code_id : null;
            $this->otherIncome->save();
            //TODO:Delete existing transactions for otherIncomes when updating.

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                app(TransactionService::class)->postTransaction(
                    $this->otherIncome,
                    $this->account_id, // Grant income or equity account
                    $this->bank_account_id, // Bank account
                    $this->amount,
                    'other_income', // Or fetch dynamically
                    $supplierId = null, // Set if applicable
                    $approved_by = null,
                    $this->donor_id,
                    $this->project_id >= 1 ? $this->project_id : null,
                    $this->sub_project_id >= 1 ? $this->sub_project_id : null,
                    $this->type,
                    $this->notes,
                    $name = null,
                    $this->class,
                    $this->currency_conversion_rate_id,
                    $this->system_code_id != -1 ? $this->system_code_id : null,
                );
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            //$//this->post_transaction($this->otherIncome);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('other-incomes.list')->with('message.success', 'Other Income saved successfully!');
    }

    public function render()
    {
        return view('livewire.accounts.edit-other-income');
    }

    public function updated($property)
    {
        $donor = Donor::where('id', $this->donor_id)->first();
        $this->projects = $donor?->projects;
        $project = Project::query()->where('id', $this->project_id)->first();
        $this->subProjects = $project?->subProjects;
    }

    public function debitBankAccount($otherIncome)
    {
        $bankAccount = Account::where('id', $this->bank_account_id)->first();
        $rate = CurrencyConversionRate::query()->find($bankAccount->currency_conversion_rate_id);

        $conversionRate = $rate?->conversion_rate;
        $usdAmount = $conversionRate ? $otherIncome->amount * $conversionRate : 0;

        if ($bankAccount->id === $otherIncome->bank_account_id) {
            $bankAccount->opening_balance -= $otherIncome->amount;
            $bankAccount->opening_balance_in_dollars -= $usdAmount;
            $bankAccount->debit -= $otherIncome->amount;
        } else {
            $otherIncome->account_id = $bankAccount->id;
        }

        $bankAccount->opening_balance += $this->amount;
        $bankAccount->opening_balance_in_dollars += $usdAmount;
        $bankAccount->debit += $otherIncome->amount;
        app(CurrencyConversionService::class)->convertKesToDollar($this->amount, $bankAccount->currency_conversion_rate_id, $bankAccount);
        $bankAccount->save();
    }

    public function creditAccount($otherIncome)
    {
        $account = Account::where('id', $this->account_id)->first();
        $rate = CurrencyConversionRate::query()->find($account->currency_conversion_rate_id);

        $conversionRate = $rate?->conversion_rate;
        $usdAmount = $conversionRate ? $otherIncome->amount * $conversionRate : 0;
        if ($account->id === $otherIncome->account_id) {
            $account->credit -= $otherIncome->amount;
            $account->opening_balance_in_dollars += $usdAmount;
            $account->opening_balance += $otherIncome->amount;
        } else {
            $otherIncome->account_id = $account->id;
        }
        $account->opening_balance -= $this->amount;
        $account->opening_balance_in_dollars -= $usdAmount;
        $account->credit += $this->amount;
        $account->save();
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
}
