<?php

namespace App\Livewire\AccountCharges;

use App\Models\Account;
use App\Models\AccountCharge;
use App\Models\FinancialPeriod;
use App\Services\Shared\TransactionService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditAccountCharge extends Component
{
    public ?AccountCharge $accountCharge;

    public $accounts;

    public $bankAccounts;

    public $bank_account_id;

    public $account_id;

    public $payment_mode;

    public $payment_date;

    public $payment_reference;

    public $amount;

    public $notes;

    public $user_id;

    public function mount(?int $id = null): void
    {
        $this->accountCharge = $id ? AccountCharge::findOrFail($id) : new AccountCharge;
        $this->bankAccounts = Account::query()
            ->whereIn('account_type', ['Cash', 'Bank'])
            ->select('id', 'name')
            ->get();

        // dd($this->bankAccounts);
        $this->accounts = Account::query()
            ->whereIn('account_type', ['Cash', 'Bank'])
            ->select('id', 'name')
            ->get();

        $this->bank_account_id = $this->accountCharge->bank_account_id;
        $this->account_id = $this->accountCharge->account_id ? $this->accountCharge->account_id : -1;
        $this->payment_mode = $this->accountCharge->payment_mode;
        $this->payment_date = $this->accountCharge->payment_date;
        $this->payment_reference = $this->accountCharge->payment_reference;
        $this->amount = $this->accountCharge->amount;
        $this->notes = $this->accountCharge->notes;
    }

    public function rules(): array
    {
        return [
            'bank_account_id' => 'required|integer',
            'account_id' => 'required|integer',
            'payment_mode' => 'required|string',
            'payment_date' => 'required|date',
            'payment_reference' => 'required|string',
            'amount' => 'required|numeric',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'bank_account_id.required' => 'This field is required',
            'account_id.required' => 'This field is required',
            'payment_mode.required' => 'This field is required',
            'payment_date.required' => 'This field is required',
            'payment_reference.required' => 'This field is required',
            'amount.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $this->accountCharge->bank_account_id = $this->bank_account_id;
            $this->accountCharge->account_id = $this->account_id;
            $this->accountCharge->payment_mode = $this->payment_mode;
            $this->accountCharge->payment_date = $this->payment_date;
            $this->accountCharge->payment_reference = $this->payment_reference;
            $this->accountCharge->amount = $this->amount;
            $this->accountCharge->notes = $this->notes;
            $this->accountCharge->user_id = auth()->user()->id;
            $this->accountCharge->save();

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->payment_date && $this->payment_date <= $openPeriod->end) {
                app(TransactionService::class)->postTransaction(
                    $this->accountCharge,
                    $this->account_id,
                    $this->bank_account_id,
                    $this->amount,
                    'account_charge',
                    $supplierId = null, // Set if applicable
                    $approved_by = null,
                    $donorId = null,
                    $projectId = null,
                    $sub_project_id = null,
                    $type = null,
                    $description = null,
                    $name = null,
                    $class = null,
                    $currency_conversion_rate_id = null,
                    $system_code_id = null,
                );
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }

        return redirect()->route('account-charges.index')->with('message.success', 'Account Charge has been added successfully!');
    }

    public function render()
    {
        return view('livewire.account-charges.edit-account-charge');
    }
}
