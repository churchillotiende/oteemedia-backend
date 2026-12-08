<?php

namespace App\Livewire\Payroll;

use App\Models\Employee;
use App\Models\IncomeTax;
use App\Models\NhifSettings;
use App\Models\NssfSettings;
use App\Models\PayeeSettings;
use App\Models\PayrollData;
use App\Models\SalaryAdvance;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Rap2hpoutre\FastExcel\FastExcel;

class GeneratePayroll extends Component
{
    public ?string $staff;

    public ?array $currency_converter;

    public ?float $basic;

    public ?float $converted_amount;

    public $nhif_amount;

    public $nssf_amount;

    public $payee_amount;

    public ?float $convertedAmount;

    public ?float $to_currency;

    public ?float $from_currency;

    public ?float $amount;

    public $month;

    public $year;

    public $employees;

    public $net_pay;

    public $status = 'Closed';

    public $incomeTax;

    public $first_band_percentage;

    public $second_band_percentage;

    public $third_band_percentage;

    public $fourth_band_percentage;

    public $excess_band_percentage;

    public $salary_advance;

    public $checkbox;

    public $fields = [];

    public $personal_relief = 0;

    public $employee_contribution;

    public $name;

    public $company = -1;

    public function mount()
    {
        // Initialize $year as the current year
        $this->year = Carbon::now()->year;

        // Initialize $month as the current month
        $this->month = Carbon::now()->format('F');
    }

    public function rules(): array
    {
        return [
            'year' => 'required',
        ];
    }

    public function render()
    {
        $departments = DB::table('departments')->get();
        $this->employees = DB::table('employees')->get();

        $unique_companies = $this->employees->pluck('company')->unique()->toArray();

        $payrollData = PayrollData::query()
            ->with('employee.fields')
            ->orderByDesc('id')
            ->when(
                ! empty($this->name),
                fn (Builder $q) => $q->where('employee_name', 'like', "%{$this->name}%")
            )
            ->get();

        return view('livewire.payroll.generate-payroll', ['departments' => $departments, 'employees' => $this->employees, 'unique_companies' => $unique_companies, 'payrollData' => $payrollData]);
    }

    public function isMonthDisabled($year, $monthName, $status)
    {
        // Check if payroll data exists for the given month and year with a closed status
        $payrollDataExists = PayrollData::where('year', $year)
            ->where('month', $monthName)
            ->where('status', $status)
            ->exists();

        // Get the current year and month
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->format('F');

        // Convert month name to its numerical representation
        $monthNumber = date('n', strtotime($monthName));

        // Get the numerical representation of the current month
        $currentMonthNumber = date('n', strtotime($currentMonth));

        // Check if the month is after the current month or if payroll data exists for the given month with a closed status
        return ($year == $currentYear && $monthNumber < $currentMonthNumber) || $payrollDataExists;
    }

    public function PayrollCalculator()
    {
        // $this->validate();
        // Tax Status Inactive=>Deducted Active=>Not deducted
        $this->employees = Employee::with(['salary', 'sections.fields'])
            ->whereNUll('deactivated_at')
            ->get();
        foreach ($this->employees as $key => $staff) {
            $total_deductions = 0;
            $total_allowances = 0;
            $gross_salary = 0;
            if ($staff->salary) {
                if ($staff->salary->deduct_payee !== null) {
                    $payee_settings = PayeeSettings::get();
                    foreach ($payee_settings as $payee_setting) {
                        if ($staff->salary->basic_salary >= $payee_setting->lower_limit && $staff->salary->basic_salary <= $payee_setting->upper_limit) {
                            $payee_percent = $payee_setting->deduction;
                            $this->payee_amount = 10 / 100 * (float) ($staff->salary->basic_salary);
                            break; // Exit the loop once a matching range is found
                        } else {
                            echo 'Salary is not withi the provided range';
                        }
                    }
                }

                foreach ($staff['fields'] as $field) {
                    if ($field['type'] === 'Income') {
                        $total_allowances = $total_allowances + (float) $field['description'];
                    } elseif ($field->type === 'Deductions') {
                        // Subtract from Gross Salary for Deduction fields
                        $this->net_pay -= (float) $field->description;
                        $total_deductions = $total_deductions + (float) $field['description'];
                    }
                }

                $nhif_settings = NhifSettings::get();

                if ($staff->salary->deduct_nhif !== null) {

                    foreach ($nhif_settings as $nhif_setting) {

                        if ($nhif_setting->allow_amount_deduction) {
                            foreach ($nhif_setting->fields as $field) {
                                $gross_salary = (float) $staff->salary->basic_salary + (float) $total_allowances;
                                $lowerLimit = $field['lower_limit'];
                                $upperLimit = $field['upper_limit'];
                                $monthlyPremium = $field['monthly_premium'];

                                // Perform your logic using the obtained values
                                if ($gross_salary >= $lowerLimit && $gross_salary <= $upperLimit) {
                                    $this->nhif_amount = $monthlyPremium;
                                    break;
                                }
                            }
                        } else {
                            $gross_salary = (float) $staff->salary->basic_salary + (float) $total_allowances;

                            $this->nhif_amount = floatval($gross_salary) / 100 * $nhif_setting->deduction_percent;
                        }
                    }
                }

                $salary_advances = SalaryAdvance::query()
                    ->get();

                foreach ($salary_advances as $salary_advance) {
                    if ($salary_advance->status === 'Approved') {
                        $this->salary_advance = $salary_advance->amount;
                        $total_deductions = $total_deductions + $this->salary_advance;
                    }
                }

                $gross_pay = (float) $staff->salary->basic_salary + (float) $total_allowances;

                $personal_relief_value = $this->AddPersonalRelief($staff->salary->allow_personal_relief);

                $nssf_amount = $this->calculateNssfAmount($gross_salary);

                $income_tax_amount = $this->calculateIncomeTax($gross_pay - $total_deductions);

                $taxable_pay = $gross_pay - $total_deductions;

                $gross_pay_after_tax = $taxable_pay - $income_tax_amount + floatval($personal_relief_value);

                $total_deductions_before_tax = $total_deductions + floatval($nssf_amount);

                $total_deductions_after_tax = $this->nhif_amount;

                $net_pay = $gross_pay_after_tax - $total_deductions_after_tax;

                $salary_advance = $this->salary_advance;

                $allowances = $total_allowances;

                if ($this->status !== 'Closed') {
                    $new_data = PayrollData::create(
                        // for single payroll_data updateOrCreate
                        // ['employee_id' => $staff->id, 'month' => $this->month], // Search criteria
                        [
                            'nhif_amount' => $this->nhif_amount,
                            'nssf_amount' => $nssf_amount,
                            'year' => $this->year,
                            'employee_id' => $staff->id,
                            'employee_name' => $staff->name,
                            'basic_salary' => $staff->salary->basic_salary,
                            'month' => $this->month,
                            'status' => $this->status,
                            'payee_amount' => $income_tax_amount,
                            'tax_status' => 'active',
                            'emp_id' => $staff->emp_id,
                            'salary_advance' => $salary_advance,
                            'total_deductions_before_tax' => $total_deductions_before_tax,
                            'taxable_pay' => $taxable_pay,
                            'income_tax' => $income_tax_amount,
                            'nhif_relief',
                            'total_allowances' => $allowances,
                            'tax_relief' => $personal_relief_value,
                            'gross_pay_after_tax' => $gross_pay_after_tax,
                            'total_deductions_after_tax' => $total_deductions_after_tax,
                            'gross_salary' => $gross_pay,
                            'net_pay' => $net_pay,
                            'employee_contribution' => $this->employee_contribution,
                            'job_title' => $staff->designation,
                            'housing_levy' => $staff->salary?->housing_levy ?? null,
                            'voluntary_nssf' => $staff->salary?->voluntary_nssf ?? null,
                            'pension' => $staff->salary?->pension ?? null,
                        ]
                    );
                    $new_data->save();
                } else {
                    $new_data = PayrollData::updateOrCreate(
                        // for single payroll_data updateOrCreate
                        ['employee_id' => $staff->id, 'month' => $this->month], // Search criteria
                        [
                            'nhif_amount' => $this->nhif_amount,
                            'nssf_amount' => $this->nssf_amount,
                            'year' => $this->year,
                            'employee_id' => $staff->id,
                            'employee_name' => $staff->name,
                            'basic_salary' => $staff->salary->basic_salary,
                            'month' => $this->month,
                            'status' => $this->status,
                            'payee_amount' => $income_tax_amount,
                            'tax_status' => 'active',
                            'emp_id' => $staff->emp_id,
                            'salary_advance' => $salary_advance,
                            'total_deductions_before_tax' => $total_deductions_before_tax,
                            'taxable_pay' => $taxable_pay,
                            'income_tax' => $income_tax_amount,
                            'nhif_relief',
                            'total_allowances' => $allowances,
                            'tax_relief' => $personal_relief_value,
                            'gross_pay_after_tax' => $gross_pay_after_tax,
                            'total_deductions_after_tax' => $total_deductions_after_tax,
                            'gross_salary' => $gross_pay,
                            'net_pay' => $net_pay,
                            'employee_contribution' => $this->employee_contribution,
                            'job_title' => $staff->designation,
                            'housing_levy' => $staff->salary?->housing_levy ?? null,
                            'voluntary_nssf' => $staff->salary?->voluntary_nssf ?? null,
                            'pension' => $staff->salary?->pension ?? null,
                        ]
                    );
                    $new_data->save();
                }
            } else {
                dd('Salary not found');
            }
        }

        return redirect(route('payrolls.list'))->with('message.success', 'Payroll Calculations are Successful');
    }

    public function AddPersonalRelief($monthlySalary)
    {
        $payee_settings = IncomeTax::query()
            ->get();

        if ($monthlySalary !== null) {
            foreach ($payee_settings as $key => $data) {
                $this->personal_relief = $data->personal_relief;
            }
        }

        return $this->personal_relief;
    }

    public function calculateIncomeTax($monthlySalary)
    {

        $payee_settings = IncomeTax::get();

        foreach ($payee_settings as $payee) {
            $tax = 0;
            // Calculate tax for the first band
            if ($monthlySalary > $payee->first_band_threshold) {
                $tax += $payee->first_band_threshold * $payee->first_band_percentage / 100; // Monthly portion
            } else {
                $tax += $monthlySalary * $payee->first_band_percentage / 100;

                return $tax; // No need to check other bands if salary is within the first band
            }

            // Calculate tax for the second band
            if ($monthlySalary > $payee->first_band_threshold + $payee->second_band_threshold) {
                $tax += $payee->second_band_threshold * $payee->second_band_percentage / 100; // Monthly portion
            } else {
                $tax += ($monthlySalary - $payee->first_band_threshold) * $payee->second_band_percentage / 100;

                return $tax; // No need to check other bands if salary is within the second band
            }

            // Calculate tax for the third band
            if ($monthlySalary > $payee->first_band_threshold + $payee->second_band_threshold + $payee->third_band_threshold) {
                $tax += $payee->third_band_threshold * $payee->third_band_percentage / 100; // Monthly portion
            } else {
                $tax += ($monthlySalary - $payee->first_band_threshold - $payee->second_band_threshold) * $payee->third_band_percentage / 100;

                return $tax; // No need to check other bands if salary is within the third band
            }

            // Calculate tax for the fourth band
            if ($monthlySalary > $payee->first_band_threshold + $payee->second_band_threshold + $payee->third_band_threshold + $payee->fourth_band_threshold) {
                $tax += $payee->fourth_band_threshold * $payee->fourth_band_percentage / 100; // Monthly portion
            } else {
                $tax += ($monthlySalary - $payee->first_band_threshold - $payee->second_band_threshold - $payee->third_band_threshold) * $payee->fourth_band_percentage / 100;

                return $tax; // No need to check other bands if salary is within the fourth band
            }

            // Calculate tax for the excess amount
            $tax += ($monthlySalary - $payee->excess_band_threshold) * $payee->excess_band_percentage / 100; // Monthly portion

            return $tax;
        }
    }

    public function calculateNssfAmount($monthlySalary)
    {

        $nssf_settings = NssfSettings::get();

        foreach ($nssf_settings as $nssf_setting) {

            $this->employee_contribution = $nssf_setting->first_employee_contribution;

            if ($monthlySalary >= $nssf_setting->first_lower_limit && $monthlySalary <= $nssf_setting->first_upper_limit) {
                $this->nssf_amount = $nssf_setting->first_employee_contribution;
                break; // Exit the loop once a matching range is found
            }

            if ($monthlySalary > $nssf_setting->second_lower_limit) {
                $this->nssf_amount = (float) $nssf_setting->first_employee_contribution + (float) (($monthlySalary - $nssf_setting->second_lower_limit) * floatval($nssf_setting->deduction_percent) / 100);
                break; // Exit the loop once a matching range is found
            } else {
                echo 'Salary is not within the provided range';
            }
        }
    }

    // private function convertToCamelCaseWithSpaces($str)
    // {
    //     return ucwords(str_replace('_', ' ', $str));
    // }

    public function getExcel()
    {
        // Retrieve data with eager loading of related employee fields
        $payrollData = PayrollData::with('employee.fields')
            // ->when(
            //     !empty($this->name),
            //     fn (Builder $q) => $q->where('employee_name', $this->name)
            // )
            // ->when(
            //     !empty($this->company),
            //     fn (Builder $q) => $q->where('company', $this->company)
            // )
            ->get();

        // Format and prepare data for export
        $formattedData = [];
        $subtotals = []; // Array to hold subtotal values

        foreach ($payrollData as $item) {
            $rowData = [];

            // Include all PayrollData fields
            $rowData['Employee ID'] = $item->emp_id;
            $rowData['Employee Name'] = $item->employee_name;
            $rowData['Basic Salary'] = $item->basic_salary;

            if ($item->employee) {

                foreach ($item->employee->fields as $field) {

                    if ($field->type == 'Income') {
                        $uniqueTitle = $field->title;

                        $rowData[$uniqueTitle] = $field->description;
                    }
                }
            }

            $rowData['Total Allowances'] = $item->total_allowances;
            $rowData['Gross Salary'] = $item->gross_salary;

            if ($item->employee) {

                foreach ($item->employee->fields as $field) {

                    if ($field->type == 'Deductions') {
                        $uniqueTitle = $field->title;

                        $rowData[$uniqueTitle] = $field->description;
                    }
                }
            }

            $rowData['Total Deductions Before Tax'] = $item->total_deductions_before_tax;
            $rowData['Salary Advance'] = $item->salary_advance;
            $rowData['NHIF Amount'] = $item->nhif_amount;
            $rowData['NSSF Amount'] = $item->nssf_amount;
            $rowData['Taxable Pay'] = $item->taxable_pay;
            $rowData['PAYEE Amount'] = $item->payee_amount;
            $rowData['Net Pay'] = $item->net_pay;

            // Calculate subtotals for numeric columns
            foreach ($rowData as $key => $value) {
                if (is_numeric($value)) {
                    $subtotals[$key] = isset($subtotals[$key]) ? $subtotals[$key] + $value : $value;
                }
            }

            $formattedData[] = $rowData;
        }

        // Add subtotal row
        $subtotalRow = ['Employee ID' => 'Subtotal'];
        foreach ($formattedData[0] as $key => $value) {
            if (is_numeric($value)) {
                $subtotalRow[$key] = isset($subtotals[$key]) ? $subtotals[$key] : 0;
            } else {
                $subtotalRow[$key] = ''; // For non-numeric columns, leave blank
            }
        }

        $formattedData[] = $subtotalRow;

        // Specify the file name and path for the exported Excel file
        $filePath = storage_path('app/public/payroll_data.xlsx');

        // Export the data to Excel
        (new FastExcel($formattedData))->export($filePath);

        // Return a response with a link to download the file
        return response()->download($filePath, 'payroll_data.xlsx');
    }
}
