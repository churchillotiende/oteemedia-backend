<?php

namespace App\Livewire\Banking;

use App\Models\Account;
use App\Models\Banking\AccountTransfer;
use App\Models\FinancialPeriod;
use App\Models\Shared\CurrencyConversionRate;
use App\Services\Shared\CurrencyConversionService;
use App\Services\Shared\TransactionService;
use DB;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class EditBankAccountTransfer extends Component
{
    public ?string $fromAccount;

    public ?string $toAccount;

    public ?string $name;

    public ?Collection $banks;

    public ?float $percent;

    public ?string $date;

    public $amount;

    public ?AccountTransfer $accountTransfer;

    public ?Collection $conversionRates;

    public ?int $conversion_rate_id;

    public function getConversionRates()
    {
        $conversionRates = CurrencyConversionRate::query()->select('id', 'conversion_rate')->get();

        return $conversionRates;
    }

    public function render()
    {
        return view('livewire.banking.edit-bank-account-transfer');
    }

    public function mount(?int $id = null)
    {
        $this->conversionRates = $this->getconversionRates();
        $this->accountTransfer = $id ? AccountTransfer::query()->findOrFail($id) : new AccountTransfer;
        $this->fromAccount = $this->accountTransfer->from_account ?? '-';
        $this->toAccount = $this->accountTransfer->to_account ?? '-';
        $this->name = $this->accountTransfer->name ?? '';
        $this->date = $this->accountTransfer->date;
        $this->banks = Account::query()
            ->select('id', 'name')
            ->whereIn('account_type', ['Bank', 'Cash'])
            ->get();
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'fromAccount' => 'required|integer',
            'toAccount' => 'required|integer',
            'amount' => 'numeric|required',
            'date' => 'required|date',
        ];
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $this->accountTransfer->from_account = $this->fromAccount;
            $this->accountTransfer->to_account = $this->toAccount;
            $this->accountTransfer->name = $this->name;
            $this->accountTransfer->amount = $this->amount;
            $this->accountTransfer->date = $this->date;

            $this->accountTransfer->save();

            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                app(CurrencyConversionService::class)->transferFunds($this->fromAccount, $this->toAccount, $this->conversion_rate_id, $this->amount);
                app(TransactionService::class)->postTransaction(
                    $this->accountTransfer,
                    $this->fromAccount, // Grant income or equity account
                    $this->toAccount, // Bank account
                    $this->amount,
                    'account_transfer', // Or fetch dynamically
                    $supplierId = null, // Set if applicable
                    $approved_by = null, $donorId = null, $projectId = null, $sub_project_id = null, $type = null, $description = null, $name = null, $class = null, $currency_conversion_rate_id = null, $system_code_id = null
                );
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            DB::commit();
        } catch (Exception $e) {
            throw $e;
        }

        return redirect()->route('account-transfers.list')->with('message', 'Record Saved Successfully');
    }
}
