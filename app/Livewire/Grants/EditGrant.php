<?php

namespace App\Livewire\Grants;

use App\Models\Account;
use App\Models\Donor;
use App\Models\FinancialPeriod;
use App\Models\Grant;
use App\Models\Project;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use App\Models\Transaction;
use App\Services\Shared\TransactionService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditGrant extends Component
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

    public $grant;

    public $account_id;

    public $bank_account_id;

    public ?int $sub_project_id = null;

    public ?Collection $subProjects;

    public ?array $types;

    public ?string $type;

    public ?Collection $conversionRates;

    public ?int $currency_conversion_rate_id;

    public ?string $class = '';

    public ?string $name;

    public ?Collection $codes;

    public ?int $system_code_id;

    public function mount(?int $id = null): void
    {
        $this->grant = $id ? Grant::findOrFail($id) : new Grant;
        $this->donors = Donor::all();
        $this->bank_accounts = Account::query()
            ->whereIn('account_type', ['Cash', 'Bank'])
            ->get();
        $this->projects = [];
        $this->accounts = Account::query()
            ->whereIn('account_type', ['Income', 'Equity'])
            ->get();
        $this->donor_id = $this->grant->donor_id;
        $this->project_id = $this->grant->project_id;
        $this->sub_project_id = $this->grant->sub_project_id ?? -1;
        $this->date = $this->grant->date;
        $this->notes = $this->grant->notes;
        $this->amount = $this->grant->amount;
        $this->account_id = $this->grant->account_id;
        $this->bank_account_id = $this->grant->bank_account_id;
        $this->type = $this->grant->type ?? '';
        $this->currency_conversion_rate_id = $this->grant->currency_conversion_rate_id ?? -1;
        $this->class = $this->grant->class ?? '';
        $this->system_code_id = $this->grant->system_code_id ?? -1;
        $this->getDetails();
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'donor_id' => 'required|integer',
            'amount' => 'required|numeric',
            'project_id' => 'nullable|integer',
            'account_id' => 'required|integer',
            'notes' => 'nullable|string',
            'bank_account_id' => 'required|integer',
            'class' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'This field is required',
            'donor_id.required' => 'This field is required',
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
            $count = Grant::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'GNO'.$rno;
            $this->grant->reference_number ??= $this->reference_number;
            $this->grant->donor_id = $this->donor_id;
            $this->grant->project_id = $this->project_id;
            $this->grant->date = $this->date;
            $this->grant->notes = $this->notes;
            $this->debitBankAccount($this->grant);
            $this->creditAccount($this->grant);
            $this->grant->amount = $this->amount;
            $this->grant->account_id = $this->account_id;
            $this->grant->bank_account_id = $this->bank_account_id;
            $this->grant->sub_project_id = $this->sub_project_id >= 1 ? $this->sub_project_id : null;
            $this->grant->currency_conversion_rate_id = $this->currency_conversion_rate_id != -1 ? $this->currency_conversion_rate_id : null;
            $this->grant->type = $this->type;
            $this->grant->class = $this->class ? $this->class : null;
            $this->grant->system_code_id = $this->system_code_id != -1 ? $this->system_code_id : null;
            $this->grant->save();
            //TODO:Delete existing transactions for grants when updating.

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                app(TransactionService::class)->postTransaction(
                    $this->grant,
                    $this->account_id, // Grant income or equity account
                    $this->bank_account_id, // Bank account
                    $this->amount,
                    'grant', // Or fetch dynamically
                    $supplierId = null, // Set if applicable
                    $approved_by = null,
                    $this->donor_id,
                    $this->project_id ? $this->project_id >= 1 : null,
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

            //$//this->post_transaction($this->grant);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('grants.index')->with('message.success', 'Grant saved successfully!');
    }

    public function render()
    {
        return view('livewire.grants.edit-grant');
    }

    public function updated($property)
    {
        $donor = Donor::where('id', $this->donor_id)->first();
        $this->projects = $donor?->projects;
        $project = Project::query()->where('id', $this->project_id)->first();
        $this->subProjects = $project?->subProjects;
    }

    public function debitBankAccount($grant)
    {
        $bankAccount = Account::where('id', $this->bank_account_id)->first();

        $rate = CurrencyConversionRate::query()->find($bankAccount->currency_conversion_rate_id);

        $conversionRate = $rate?->conversion_rate;

        $usdAmount = $conversionRate ? $grant->amount * $conversionRate : 0;

        if ($bankAccount->id === $grant->bank_account_id) {
            $bankAccount->opening_balance -= $grant->amount;
            $bankAccount->opening_balance_in_dollars -= $usdAmount;
            $bankAccount->debit -= $grant->amount;
        } else {
            $grant->account_id = $bankAccount->id;
        }

        $bankAccount->opening_balance += $this->amount;
        $bankAccount->opening_balance_in_dollars += $usdAmount;
        $bankAccount->debit += $grant->amount;
        $bankAccount->save();
    }

    public function creditAccount($grant)
    {
        $account = Account::where('id', $this->account_id)->first();
        $rate = CurrencyConversionRate::query()->find($account->currency_conversion_rate_id);

        $conversionRate = $rate?->conversion_rate;
        $usdAmount = $conversionRate ? $grant->amount * $conversionRate : 0;

        if ($account->id === $grant->account_id) {
            $account->opening_balance += $grant->amount;
            $account->opening_balance_in_dollars += $usdAmount;
            $account->credit -= $grant->amount;

        } else {
            $grant->account_id = $account->id;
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
