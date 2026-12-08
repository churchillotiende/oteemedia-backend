<?php

namespace App\Livewire\Employees\Reports;

use App\Models\PayrollData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;
use Rap2hpoutre\FastExcel\FastExcel;

class Salaries extends Component
{
    #[Url]
    public ?string $search;

    public function render()
    {
        $users = PayrollData::query()
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.employees.reports.salaries', compact('users'));
    }

    public function exportExcel()
    {
        $users = PayrollData::query()
            ->select('emp_id', 'employee_name', 'basic_salary', 'gross_salary', 'payee_amount', 'net_pay')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->orderByDesc('id')
            ->get();

        $formattedUsers = $users->map(function ($user) {
            $formattedUser = [];
            foreach ($user->getAttributes() as $key => $value) {
                $formattedKey = Str::upper(str_replace('_', ' ', $key));
                $formattedUser[$formattedKey] = $value;
            }

            return $formattedUser;
        });
        // Specify the export file path
        $filePath = storage_path('employee-salaries.xlsx');

        // Export the users to Excel
        (new FastExcel($formattedUsers))->export($filePath);

        // You can also return a response to trigger a download
        return response()->download($filePath, 'employee-salaries.xlsx');
    }

    public function exportSalariesPdf()
    {
        $salaries = PayrollData::query()
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->get();
        $pdfContent = Pdf::loadView('livewire.printables.salaries', [
            'salaries' => $salaries,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Salaries.pdf'
        );
    }
}
