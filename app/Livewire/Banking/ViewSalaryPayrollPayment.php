<?php

namespace App\Livewire\Banking;

use App\Models\Account;
use App\Models\Donor;
use App\Models\Employee;
use App\Models\Payment;
use App\Models\Payroll\SalaryPayroll;
use App\Models\Payroll\SalaryPayslip;
use App\Models\Payroll\SalaryPayslipKeyValue;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use App\Models\Tax;
use App\Services\Shared\FinancialPeriodService;
use App\Services\Shared\TransactionService;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Schema;

class ViewSalaryPayrollPayment extends Component
{
    public ?SalaryPayroll $salary_payroll;

    public string $month;

    public int $year;

    public ?bool $checkbox;

    public $withholdingPercent;

    public ?int $accountId;

    public $bankAccounts = [];

    public ?Collection $accounts;

    public ?string $cheque_number;

    public ?int $debitaccountId;

    public ?string $record_no;

    public ?string $payment_reference;

    public ?Collection $taxes;

    public ?array $payslipColumns;

    public ?string $columnName;

    public ?array $columnTotals;

    public ?string $payment_date;

    public $selectAll = false;

    public ?array $selectedPayslips;

    public $amount;

    public $notes;

    public $payment_method;

    public ?Collection $subProjects;

    public ?int $sub_project_id = null;

    public ?int $project_id = null;

    public ?Collection $projects;

    public ?Collection $conversionRates;

    public ?int $currency_conversion_rate_id = null;

    public ?string $type;

    public ?array $types;

    public ?int $approved_by = null;

    public ?string $class;

    public ?int $system_code_id = null;

    public ?Collection $approvers;

    public ?Collection $codes;

    public ?Collection $donors;

    public ?int $donor_id = null;

    public function approvers()
    {
        $approvers = Employee::query()->select('id', 'name', 'surname')->get();

        return $approvers;
    }

    public function toggleSelectAll()
    {
        $this->selectedPayslips = $this->selectAll ? array_fill_keys($this->getPayslipIds(), true) : [];
    }

    private function getPayslipIds()
    {
        $payslipIds = $this->salary_payroll->payslips->pluck('id')->toArray();

        return $payslipIds;
    }

    public function toggleSelectedPayslips()
    {
        $this->selectAll = false;
    }

    public function render()
    {
        return view('livewire.banking.view-salary-payroll-payment');
    }

    public function rules()
    {
        // Fetch the bank account balance
        $bankAccount = Account::query()->findOrFail($this->accountId);

        // $balance = $this->salary_payroll->total - $this->salary_payroll->paid();

        return [
            'amount' => [
                'required',
                'numeric',
                // 'max:'.$balance,
                'max:'.$bankAccount->opening_balance,
            ],
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
        ];
    }

    public function mount(SalaryPayroll $salary_payroll)
    {
        $salary_payroll->load('payslips.employee');
        $this->salary_payroll = $salary_payroll;
        $this->record_no = $this->salary_payroll->record_no_string;
        $this->month = $salary_payroll->month_string;
        $this->year = $salary_payroll->year;
        $this->columnName = '';

        $this->debitaccountId = -1;
        $this->accountId = -1;

        $this->bankAccounts = Account::query()->where('account_type', 'Bank')->get();

        $this->taxes = Tax::all();

        $this->accounts = Account::query()
            ->whereIn('account_type', ['Other Current Liability'])
            ->select('id', 'name')
            ->get();
        $this->payslipColumns = $this->getSalaryPayslipColumns();

        foreach ($salary_payroll->payslips as $payslip) {
            $this->selectedPayslips[$payslip->id] = true;
        }
        $this->projects = Project::query()->select('id', 'name')->get();
        $this->subProjects = SubProject::query()->select('id', 'name')->get();
        $this->approvers = $this->approvers();
        $this->getDetails();
        $this->donors = $this->getDonors();
        $this->sub_project_id = -1;
        $this->type = '';
        $this->class = '';
        $this->currency_conversion_rate_id = -1;
        $this->system_code_id = -1;
    }

    public function updated($property)
    {
        $donor = $this->donor_id ? Donor::query()->where('id', $this->donor_id)->first() : null;
        $this->projects = $donor?->projects;
        $project = $this->project_id ? Project::query()->where('id', $this->project_id)->first() : null;
        $this->subProjects = $project?->subProjects;
    }

    public function paySalary()
    {
        $financialPeriodService = app(FinancialPeriodService::class);
        $transactionService = app(TransactionService::class);

        $this->validate();

        try {
            DB::beginTransaction();

            $count = Payment::withTrashed()->count();
            $rno = $count + 1;

            $payment = Payment::create([
                'reference_number' => $this->generatePaymentReference(),
                'payment_date' => $this->payment_date,
                'payment_method' => $this->payment_method, // or other methods based on your UI
                'amount' => $this->amount,
                'payable_type' => SalaryPayroll::class,
                'payable_id' => $this->salary_payroll->id,
                'notes' => $this->notes,
                'cheque_number' => 'CHQ'.$rno,
                'user_id' => auth()->id(),
                'withholding_tax' => 0, // Update logic if withholding tax applies
                'amount_paid' => $this->amount,
                'receipt_no' => 'RECNO'.$rno,
            ]);

            if (! $financialPeriodService->isDateInOpenPeriod($payment->payment_date)) {
                DB::rollBack();
                session()->flash('message.danger', 'Payment date is not within an open financial period.');

                return;
            }

            $transactionService->postTransaction($payment, $this->accountId, $this->debitaccountId, $this->amount, 'wages_and_salary', null, $this->approved_by ? $this->approved_by : null, $this->donor_id, $this->project_id, $this->sub_project_id != -1 ? $this->sub_project_id : null, $this->type ? $this->type : null, $this->notes ? $this->notes : null, $name = null, $this->class ? $this->class : null, $this->currency_conversion_rate_id != -1 ? $this->currency_conversion_rate_id : null, $this->system_code_id ? $this->system_code_id : null);

            // $payslip->update(['status' => 'Paid'])

            // $this->salary_payroll->update(['status' => 'Completed']);

            DB::commit();

            session()->flash('message.success', 'Salary payments processed successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            session()->flash('message.danger', 'An error occurred while processing salary payments.');
        }
    }

    public function getSalaryPayslipColumns()
    {
        $payslipTable = (new SalaryPayslip)->getTable();

        $payslipColumns = Schema::getColumnListing($payslipTable);

        $desiredPayslipColumns = ['nssf', 'gross_income_tax', 'net_income_tax', 'personal_relief', 'insurance_relief', 'net_salary', 'nhif'];

        $filteredPayslipColumns = array_intersect($payslipColumns, $desiredPayslipColumns);

        $keyValues = SalaryPayslipKeyValue::query()->distinct()->pluck('key')->toArray();

        // Merge the main columns and key values
        $mergedColumns = array_unique(array_merge($filteredPayslipColumns, $keyValues));

        $humanReadableColumns = array_map(function ($column) {
            return ucwords(str_replace('_', ' ', $column));
        }, $mergedColumns);

        return $humanReadableColumns;
    }

    public function calculateColumnTotals()
    {
        $payslips = $this->salary_payroll->payslips;

        foreach ($this->payslipColumns as $column) {
            $dbColumn = strtolower(str_replace(' ', '_', $column));

            $selectedPayslipIds = $payslips->whereIn('id', array_keys(array_filter($this->selectedPayslips)))->pluck('id');

            if (Schema::hasColumn((new SalaryPayslip)->getTable(), $dbColumn)) {
                $this->columnTotals[$column] = $payslips->whereIn('id', $selectedPayslipIds)->sum($dbColumn);
            } else {
                $keyValueTotal = SalaryPayslipKeyValue::query()->where('key', $column)->whereIn('salary_payslip_id', $selectedPayslipIds)->sum('amount');

                $this->columnTotals[$column] = $keyValueTotal;
            }
        }
    }

    public function updatedColumnName($value)
    {
        $this->calculateColumnTotals();
        if (array_key_exists($value, $this->columnTotals)) {
            $this->amount = $this->columnTotals[$value];
        } else {
            $this->amount = 0;
        }
    }

    private function generatePaymentReference(): string
    {
        $count = Payment::withTrashed()->count() + 1;

        return 'PN'.str_pad((string) $count, 6, '0', STR_PAD_LEFT);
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

    public function getDonors()
    {
        $donors = Donor::query()
            ->whereHas('transactions')
            ->get();

        return $donors;
    }
}
