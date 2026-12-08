<?php

namespace App\Livewire\Payroll;

use App\Models\PayrollData;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Rap2hpoutre\FastExcel\FastExcel;

class ListPayrolls extends Component
{
    public $payrollData;

    public $name;

    public function mount()
    {
        $this->payrollData = PayrollData::query()
            ->with('employee.fields')
            ->orderByDesc('id')
            ->when(
                ! empty($this->name),
                fn (Builder $q) => $q->where('employee_name', 'like', "%{$this->name}%")
            )
            ->get();
    }

    public function render()
    {
        return view('livewire.payroll.list-payrolls');
    }

    public function getExcel()
    {
        // Retrieve data with eager loading of related employee fields
        $payrollData = PayrollData::query()
            ->with('employee.fields')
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

            foreach ($item->employee->fields as $field) {

                if ($field->type == 'Income') {
                    $uniqueTitle = $field->title.'_'.$field->id;
                    $rowData[$uniqueTitle] = $field->description;
                }
            }

            $rowData['Total Allowances'] = $item->total_allowances;
            $rowData['Gross Salary'] = $item->gross_salary;

            foreach ($item->employee->fields as $field) {
                if ($field->type == 'Deductions') {
                    $uniqueTitle = $field->title.'_'.$field->id;
                    $rowData[$uniqueTitle] = $field->description;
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
