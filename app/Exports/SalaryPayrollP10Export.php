<?php

namespace App\Exports;

use App\Models\Payroll\SalaryPayslip;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalaryPayrollP10Export implements FromCollection, ShouldAutoSize, WithHeadings
{
    use Exportable;

    public function __construct(public int $payroll_id) {}

    public function headings(): array
    {
        return [
            'Pin of Employee',                                      // A
            'Name of Employee',                                     // B
            'Residential Status',                                   // C^
            'Type of Employee',                                     // D^
            'Basic Salary',                                         // E
            'Housing Allowance',                                    // F
            'Transport Allowance',                                  // G
            'Leave Pay',                                            // H
            'Over Time Allowance',                                  // I
            "Director's Fee",                                       // J
            'Lump Sum Payment if any',                              // K
            'Other Allowance',                                      // L
            'Total Cash Pay (A)',                                   // M**
            'Value of Car Benefit',                                 // N
            'Other Non Cash Benefits',                              // O
            'Total Non Cash Pay',                                   // P**
            'Global Income',                                        // Q**
            'Type of Housing',                                      // R^
            'Rent of House/Market Value',                           // S**
            'Computed Rent of House',                               // T**
            'Rent Recovered from Employee',                         // U**
            'Net Value of Housing',                                 // V**
            'Total Gross Pay',                                      // W**
            '30% of Cash Pay (J)',                                  // X**
            'Actual Contribution (K)',                              // Y**
            'Permissible Limit (L)',                                // Z**
            'Mortage Interest',                                     // AA**
            'Deposit on Home',                                      // AB**
            'Amount of Benefit',                                    // AC**
            'Taxable Pay (Ksh) (P) = (I - O)',                      // AD**
            'Taxable Pay (Ksh) (Q) = (P)Slab Rate',                 // AE**
            'Monthly Personal Relief',                              // AF**
            'Amount of Insurance Relief',                           // AG**
            'PAYE Tax',                                             // AH**
            'Self Assessed PAYE Tax',                               // AI
        ];
    }

    public function collection()
    {
        $results = SalaryPayslip::query()
            ->where('salary_payroll_id', $this->payroll_id)
            ->with('employee.statutory')
            ->with('keyValues')
            ->get()
            ->map(fn (SalaryPayslip $payslip) => [
                'Pin of Employee' => $payslip->employee->statutory?->kra_pin ?? '',         // A
                'Name of Employee' => $payslip->employee->name ?? '',                       // B
                'Residential Status' => '',                                                // C^
                'Type of Employee' => '',                                                  // D^
                'Basic Salary' => $payslip->basic_salary,                                  // E
                'Housing Allowance' => 0,                                                   // F
                'Transport Allowance' => 0,                                                 // G
                'Leave Pay' => 0,                                                           // H
                'Over Time Allowance' => 0,                                                 // I
                "Director's Fee" => 0,                                                      // J
                'Lump Sum Payment if any' => 0,                                             // K
                'Other Allowance' => 0,                                                     // L
                'Total Cash Pay (A)' => 0,                                                  // M**
                'Value of Car Benefit' => 0,                                                // N
                'Other Non Cash Benefits' => 0,                                             // O
                'Total Non Cash Pay' => 0,                                                  // P**
                'Global Income' => 0,                                                       // Q**
                'Type of Housing' => '',                                                    // R^
                'Rent of House/Market Value' => 0,                                          // S**
                'Computed Rent of House' => 0,                                              // T**
                'Rent Recovered from Employee' => 0,                                        // U**
                'Net Value of Housing' => 0,                                                // V**
                'Total Gross Pay' => 0,                                                     // W**
                '30% of Cash Pay (J)' => 0,                                                 // X**
                'Actual Contribution (K)' => 0,                                             // Y**
                'Permissible Limit (L)' => 0,                                               // Z**
                'Mortage Interest' => 0,                                                    // AA**
                'Deposit on Home' => 0,                                                     // AB**
                'Amount of Benefit' => 0,                                                   // AC**
                'Taxable Pay (Ksh) (P) = (I - O)' => 0,                                     // AD**
                'Taxable Pay (Ksh) (Q) = (P)Slab Rate' => 0,                                // AE**
                'Monthly Personal Relief' => 0,                                             // AF**
                'Amount of Insurance Relief' => 0,                                          // AG**
                'PAYE Tax' => 0,                                                            // AH**
                'Self Assessed PAYE Tax' => $payslip->net_income_tax,                       // AI
            ]);

        return $results;
    }
}
