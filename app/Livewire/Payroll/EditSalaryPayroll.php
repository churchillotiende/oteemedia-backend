<?php

namespace App\Livewire\Payroll;

use App\Models\Employee;
use App\Models\Payroll\SalaryPayroll;
use App\Models\Payroll\SalaryPayslip;
use App\Models\Payroll\SalaryPayslipKeyValue;
use App\Models\Payroll\SalaryRule;
use App\Models\Payroll\SalaryRule as SR;
use App\Services\Payroll\PayrollTaxCalculationService;
use App\Services\Payroll\PayslipKeyValuesService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Component;

class EditSalaryPayroll extends Component
{
    public int $month;

    public int $year;

    public int $min_month;

    public int $min_year;

    public string $status;

    public ?int $payroll_id;

    public ?SalaryPayroll $payroll;

    public function rules(): array
    {
        $max_month = $this->payroll?->month ?? 12;

        return [
            'month' => "required|integer|min:{$this->min_month}|max:{$max_month}",
            'year' => "required|integer|min:{$this->min_year}|max:{$this->min_year}",
        ];
    }

    public function messages(): array
    {
        $Y = $this->min_year;
        $M = str_pad("{$this->min_month}", 2, '0', STR_PAD_LEFT);
        $d = now()->format('d');

        $min_month = Carbon::parse("{$d}-{$M}-{$Y}")->format('F');

        $max_month = $this->payroll?->month ?? 12;
        $max_month = Carbon::parse("{$d}-{$max_month}-{$Y}")->format('F');

        return [
            'month.min' => "The month must be atleast {$min_month}.",
            'month.max' => "The month must not be greater than {$max_month}.",
        ];
    }

    #[Computed]
    public function employees(): array
    {
        $amount_type_col = \DB::raw('salary_rules.amount_type');
        $is_taxable_col = \DB::raw('salary_rules.is_taxable');
        $amount_col = \DB::raw('salary_rules.amount');
        $deducts_from_col = \DB::raw('salary_rules.deducts_from');
        $employees = Employee::query()
            ->with([
                'deductionRulesPercentageBasic',
                'deductionRulesPercentageGross',
            ])
            ->withSum(
                [
                    'earningRules as earnings_fixed_taxable_sum' => fn (
                        Builder $q
                    ) => $q
                        ->where($amount_type_col, SR::AMOUNT_FIXED)
                        ->where($is_taxable_col, true),
                ],
                $amount_col
            )
            ->withSum(
                [
                    'earningRules as earnings_fixed_untaxable_sum' => fn (
                        Builder $q
                    ) => $q
                        ->where($amount_type_col, SR::AMOUNT_FIXED)
                        ->where($is_taxable_col, false),
                ],
                $amount_col
            )
            ->withSum(
                [
                    'deductionRules as deductions_fixed_basic_sum' => fn (
                        Builder $q
                    ) => $q
                        ->where($amount_type_col, SR::AMOUNT_FIXED)
                        ->where($deducts_from_col, SR::DEDUCTS_BASIC),
                ],
                $amount_col
            )
            ->withSum(
                [
                    'deductionRules as deductions_fixed_gross_sum' => fn (
                        Builder $q
                    ) => $q
                        ->where($amount_type_col, SR::AMOUNT_FIXED)
                        ->where($deducts_from_col, SR::DEDUCTS_GROSS),
                ],
                $amount_col
            )
            ->with('salaryStructure')
            ->with('salary')
            ->orderBy('id')
            ->get()
            ->map(function (Employee $employee) {
                $basic_salary = floatval($employee->salary?->basic_salary ?? 0);
                // TODO: Get gross from churchill
                $gross_salary = floatval($employee->salary?->basic_salary ?? 0);

                $item = [
                    'id' => $employee->id,
                    'name' => $employee->name,

                    'has_paye' => $employee->salary?->deduct_payee,
                    'has_nssf' => $employee->salary?->deduct_nssf,
                    'has_nhif' => $employee->salary?->deduct_nhif,

                    'basic_salary' => $basic_salary,
                    'earnings_rules_sum' => $employee['earnings_rules_sum'],

                    'earnings_fixed_taxable_sum' => ($earnings_fixed_taxable_sum = floatval(
                        $employee['earnings_fixed_taxable_sum'] ?? 0
                    )),
                    'earnings_fixed_untaxable_sum' => ($earnings_fixed_untaxable_sum = floatval(
                        $employee['earnings_fixed_untaxable_sum'] ?? 0
                    )),
                    'deductions_fixed_basic_sum' => ($deductions_fixed_basic_sum = floatval(
                        $employee['deductions_fixed_basic_sum'] ?? 0
                    )),
                    'deductions_fixed_gross_sum' => ($deductions_fixed_gross_sum = floatval(
                        $employee['deductions_fixed_gross_sum'] ?? 0
                    )),

                    'deduction_rules_percentage_basic' => $employee->deductionRulesPercentageBasic
                        ->map(fn ($rule) => $rule['amount'])
                        ->toArray(),
                    'deduction_rules_percentage_gross' => $employee->deductionRulesPercentageGross
                        ->map(fn ($rule) => $rule['amount'])
                        ->toArray(),
                ];

                $deduction_rules_pc_basic_sum = (float) $employee->deductionRulesPercentageBasic->reduce(
                    fn (?float $carry, $rule) => $carry +
                        ($basic_salary * floatval($rule['amount'])) / 100,
                    0
                );
                $item['deduction_rules_percentage_basic_sum'] = $deduction_rules_pc_basic_sum;

                $deduction_rules_pc_gross_sum = (float) $employee->deductionRulesPercentageGross->reduce(
                    function (?float $carry, $rule) use ($basic_salary) {
                        $amount =
                            ($basic_salary * floatval($rule['amount'])) / 100;
                        $cap_limit = floatval($rule['cap_limit'] ?? 0);
                        if ($cap_limit) {
                            $amount =
                                $amount > $cap_limit ? $cap_limit : $amount;
                        }

                        return $carry + $amount;
                    },
                    0
                );
                $item['deduction_rules_percentage_gross_sum'] = $deduction_rules_pc_gross_sum;

                $item['taxable_earnings'] =
                    $basic_salary +
                    $earnings_fixed_taxable_sum -
                    $deduction_rules_pc_basic_sum -
                    $deductions_fixed_basic_sum;
                $item['untaxable_earnings'] =
                    $earnings_fixed_untaxable_sum -
                    $deductions_fixed_gross_sum -
                    $deduction_rules_pc_gross_sum;

                return $item;
            })
            ->toArray();

        // dd($employees);
        return $employees;
    }

    public function mount(?int $salary_payroll_id = null)
    {
        $this->payroll = $salary_payroll_id ? SalaryPayroll::query()
            ->findOrFail($salary_payroll_id) : null;
        $this->payroll_id = $salary_payroll_id;
        $this->status = $this->payroll?->status ?? SalaryPayroll::STATUS_PENDING;

        $this->month = $this->payroll?->month ?? (int) now()->format('m');
        $this->year = $this->payroll?->year ?? (int) now()->format('Y');

        $this->min_month = (int) now()->format('m');
        $this->min_year = (int) now()->format('Y');

        $latestPayroll = SalaryPayroll::query()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->first();

        if ($latestPayroll) {
            if ($latestPayroll->year > $this->min_year) {
                $this->min_year = $latestPayroll->year;
            }
            if ($latestPayroll->year >= $this->min_year && $latestPayroll->month >= $this->min_month) {
                $this->min_month = $latestPayroll->month + 1;
            }
        }

        if ($this->payroll?->id) {
            $this->min_year = $this->payroll->year;
            $this->min_month = $this->payroll->month;
        }
    }

    public function render()
    {
        return view('livewire.payroll.edit-salary-payroll');
    }

    public function submit()
    {
        $this->validate();

        \DB::transaction(function () {
            $prev_payroll = SalaryPayroll::query()
                ->withTrashed()
                ->select('record_no')
                ->orderByDesc('id')
                ->first();
            $record_no = $prev_payroll?->record_no
                ? $prev_payroll->record_no + 1
                : 1;

            $record_no = $prev_payroll?->record_no
                ? $prev_payroll->record_no + 1
                : 1;
            $payroll = SalaryPayroll::query()->firstOrNew([
                'year' => $this->year,
                'month' => $this->month,
            ]);

            $month_year = Carbon::parse(
                "{$this->year}-{$this->month}-01"
            )->format('F Y');
            $payroll->batch_name ??= "{$month_year}";
            $payroll->month = $this->month;
            $payroll->year = $this->year;
            $payroll->record_no ??= $record_no;
            $payroll->record_no_string ??= "PROLL-$record_no";
            $payroll->gross_total = 0;
            $payroll->net_total = 0;
            $payroll->status = $this->status;
            $payroll->save();

            $added_payslips = [];
            $added_key_values = [];
            foreach ($this->employees() as $employee) {
                $payslip = SalaryPayslip::query() // --
                    ->firstOrCreate([
                        'salary_payroll_id' => $payroll->id,
                        'employee_id' => $employee['id'],
                    ]);

                $keyValues = new PayslipKeyValuesService(
                    $payroll->id,
                    $payslip->id,
                    $employee['id'],
                    $employee['basic_salary']
                );

                $basic_salary = floatval($employee['basic_salary']);
                $gross_salary = floatval($employee['taxable_earnings'] ?? 0);

                $taxable_salary = $gross_salary;
                $nssf = 0;
                if ($employee['has_nssf']) {
                    $nssf = PayrollTaxCalculationService::nssf($gross_salary);
                    $taxable_salary = $gross_salary - $nssf;
                }

                $income_tax = $income_tax_relief = 0.0;
                if ($employee['has_paye']) {
                    [
                        $income_tax,
                        $income_tax_relief,
                    ] = PayrollTaxCalculationService::income_tax(
                        $taxable_salary
                    );
                }

                $nhif = $nhif_relief = 0;
                if ($employee['has_nhif']) {
                    [$nhif, $nhif_relief] = PayrollTaxCalculationService::nhif(
                        $gross_salary
                    );
                }

                $net_income_tax = $income_tax - $nhif_relief - $income_tax_relief;
                $net_income_tax = $net_income_tax > 0 ? $net_income_tax : 0;

                $payslip->basic_salary = $basic_salary;
                $payslip->gross_salary = $gross_salary;
                $payslip->nssf = $nssf;
                $payslip->taxable_salary = $taxable_salary;
                $payslip->gross_income_tax = $income_tax;
                $payslip->insurance_relief = $nhif_relief;
                $payslip->personal_relief = $income_tax_relief;
                $payslip->net_income_tax = $net_income_tax;
                $payslip->nhif = $nhif;

                $total_deductions = $net_income_tax + $nssf + $nhif;
                $payslip->net_salary = $net_salary =
                    $gross_salary +
                    $employee['untaxable_earnings'] -
                    $total_deductions;
                $payslip->status = SalaryPayslip::STATUS_PENDING;
                $payslip->save();

                $payroll->gross_total += $payslip->gross_salary;
                $payroll->net_total += $payslip->net_salary;
                $added_payslips[] = $payslip->id;

                $salaryRuleQuery = SalaryRule::query()->whereHas(
                    'employeeFields',
                    function (Builder $q) use ($employee) {
                        $q->where('employee_id', $employee['id']);
                    }
                );

                $earningQuery = (clone $salaryRuleQuery)
                    ->where('type', SR::TYPE_EARNING)
                    ->where('amount_type', SR::AMOUNT_FIXED);

                $deductionQuery = (clone $salaryRuleQuery)->where(
                    'type',
                    SR::TYPE_DEDUCTION
                );

                $added_key_values[] = $keyValues->earning(
                    'Basic Salary',
                    $basic_salary
                );

                (clone $earningQuery)
                    ->where('is_taxable', true)
                    ->get()
                    ->each(function (SalaryRule $rule) use (
                        &$added_key_values,
                        $keyValues
                    ) {
                        $added_key_values[] = $keyValues->earning(
                            $rule->name,
                            floatval($rule->amount)
                        );
                    });

                (clone $deductionQuery)
                    ->where('amount_type', SR::AMOUNT_FIXED)
                    ->where('deducts_from', SR::DEDUCTS_BASIC)
                    ->get()
                    ->each(function (SalaryRule $rule) use (
                        &$added_key_values,
                        $keyValues
                    ) {
                        $added_key_values[] = $keyValues->deduction(
                            $rule->name,
                            floatval($rule->amount)
                        );
                    });

                (clone $deductionQuery)
                    ->where('amount_type', SR::AMOUNT_PERCENTAGE)
                    ->where('deducts_from', SR::DEDUCTS_BASIC)
                    ->get()
                    ->each(function (SalaryRule $rule) use (
                        &$added_key_values,
                        $keyValues,
                        $basic_salary
                    ) {
                        $amount =
                            ($basic_salary * floatval($rule->amount)) / 100;
                        $cap_limit = floatval($rule->cap_limit ?? 0);
                        if ($cap_limit) {
                            $amount =
                                $amount > $cap_limit ? $cap_limit : $amount;
                        }

                        $added_key_values[] = $keyValues->deduction(
                            $rule->name,
                            floatval($amount)
                        );
                    });

                $added_key_values[] = $keyValues->earning(
                    'Gross Salary',
                    $gross_salary
                );
                $added_key_values[] = $keyValues->deduction('NSSF', $nssf);
                $added_key_values[] = $keyValues->earning(
                    'Taxable Salary',
                    $taxable_salary
                );
                $added_key_values[] = $keyValues->deduction(
                    'Gross Income Tax',
                    $income_tax
                );
                $added_key_values[] = $keyValues->earning(
                    'Insurance Relief',
                    $income_tax_relief
                );
                $added_key_values[] = $keyValues->earning(
                    'Personal Relief',
                    $nhif_relief
                );
                $added_key_values[] = $keyValues->deduction(
                    'Net Income Tax (PAYE)',
                    $net_income_tax
                );
                $added_key_values[] = $keyValues->deduction('NHIF', $nhif);

                (clone $earningQuery)
                    ->where('is_taxable', false)
                    ->get()
                    ->each(function (SalaryRule $rule) use (
                        &$added_key_values,
                        $keyValues
                    ) {
                        $added_key_values[] = $keyValues->earning(
                            $rule->name,
                            floatval($rule->amount)
                        );
                    });

                (clone $deductionQuery)
                    ->where('amount_type', SR::AMOUNT_FIXED)
                    ->where('deducts_from', SR::DEDUCTS_GROSS)
                    ->get()
                    ->each(function (SalaryRule $rule) use (
                        &$added_key_values,
                        $keyValues
                    ) {
                        $added_key_values[] = $keyValues->deduction(
                            $rule->name,
                            floatval($rule->amount)
                        );
                    });

                (clone $deductionQuery)
                    ->where('amount_type', SR::AMOUNT_PERCENTAGE)
                    ->where('deducts_from', SR::DEDUCTS_GROSS)
                    ->get()
                    ->each(function (SalaryRule $rule) use (
                        &$added_key_values,
                        $keyValues,
                        $basic_salary
                    ) {
                        $amount =
                            ($basic_salary * floatval($rule->amount)) / 100;
                        $cap_limit = floatval($rule->cap_limit ?? 0);
                        if ($cap_limit) {
                            $amount =
                                $amount > $cap_limit ? $cap_limit : $amount;
                        }

                        $added_key_values[] = $keyValues->deduction(
                            $rule->name,
                            floatval($amount)
                        );
                    });

                $added_key_values[] = $keyValues->earning(
                    'Net Salary',
                    $net_salary
                );
            }

            $payroll->save();

            SalaryPayslipKeyValue::query()
                ->where('salary_payroll_id', $payroll->id)
                ->whereNotIn('id', $added_key_values)
                ->delete();

            SalaryPayslip::query()
                ->where('salary_payroll_id', $payroll->id)
                ->whereNotIn('id', $added_payslips)
                ->delete();
        });

        return redirect()
            ->route('payroll.salary-payrolls')
            ->with('message.success', 'Payroll generated successfully.');
    }

    public function close_payroll()
    {
        $this->status = SalaryPayroll::STATUS_CLOSED;

        $this->submit();
    }
}
