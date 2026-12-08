<?php

namespace App\Livewire\Payroll;

use App\Models\PayrollData;
use Illuminate\Support\Facades\Response;
use Livewire\Component;
use Rap2hpoutre\FastExcel\FastExcel;

class PayrollDataExport extends Component
{
    // public function render()
    // {
    //     $payrolls = [];

    //     $payroll_report = PayrollData::get();
    //     // foreach($payroll_report as $report){
    //     //     $payrolls[] =json_decode(
    //     //         json_encode([
    //     //           'company'=>$report->company,
    //     //           'EmployeeID'=>$report->employee_id,
    //     //         ])
    //     //         );
    //     // }
    //     // return response()->download(
    //     //     (new FastExcel($payroll_report))->export('payrolls.xlsx')
    //     // );

    //     return (new FastExcel($payroll_report))->download('payrolls.xlsx');

    //   }
    // public function render()
    // {
    //     // Get your data from the PayrollDataExport class or wherever it is stored
    //     $data = PayrollData::all();

    //     // Transform the data into a format suitable for exporting
    //     $formattedData = $data->map(function ($item) {
    //         return [
    //             'ID' => $item->id,
    //             'Company' => $item->company,
    //             'Department' => $item->department,
    //             // Add more columns as needed
    //         ];
    //     });

    //     // Specify the file name and path for the exported Excel file
    //     $filePath = storage_path('payroll_data.xlsx');

    //     // Export the data to Excel using fastexcel
    //     return (new FastExcel($formattedData))->download('payroll_data.xlsx');

    //     // You can also return a response to download the file directly
    //     //  return response()->download($filePath, 'payroll_data.xlsx');

    // }

    // public function getPayrollDataExcel()
    // {
    //     //   $start_date = $this->start_date;
    //     //   $end_date = $this->end_date;
    //     $payrolls = [];

    //     $payroll_report = PayrollData::get();
    //     dd($payroll_data);

    //     if (File::exists(public_path('file.xlsx'))) {
    //         $deleted = File::delete(public_path('file.xlsx'));
    //         if ($deleted) {
    //             Log::info('Payrollreport::Deleted file.xlsx');
    //         }
    //     }

    //     return response()->download(
    //         (new FastExcel($payroll_report))->export('file.xlsx', function ($tax) {
    //             return [
    //                 'PRODUCT' => $tax->name,
    //                 'TAX PERCENTAGE' => $tax->frozen_tax_rate,
    //                 'TAX METHOD' => $tax->frozen_tax_method,
    //                 'TOTAL TAX' => $tax->tax_amount,
    //             ];
    //         })
    //     );

    //     return (new FastExcel($tax_report))->download('file.xlsx', function ($tax) {
    //         return [
    //             'PRODUCT' => $tax->name,
    //             'TAX PERCENTAGE' => $tax->frozen_tax_rate,
    //             'TAX METHOD' => $tax->frozen_tax_method,
    //             'TOTAL TAX' => $tax->tax_amount,
    //         ];
    //     });
    // }

    public function getPayrollDataExcel() {}
}
