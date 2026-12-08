<?php

namespace App\Livewire\Employees\Reports;

use App\Models\LogoSetting;
use App\Models\SalaryAdvance;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Rap2hpoutre\FastExcel\FastExcel;

class SalaryAdvanceReport extends Component
{
    public $print_logo;

    public $app_logo;

    public $existing_app_logo;

    public $existing_print_logo;

    public $saved_print_logo;

    public $saved_app_logo;

    public $status;

    public $search;

    public function mount()
    {
        $this->existing_print_logo = LogoSetting::where('name', 'Print Logo')->first();
        $this->existing_app_logo = LogoSetting::where('name', 'App Logo')->first();
        if (isset($this->existing_print_logo)) {
            $this->saved_print_logo = Storage::url($this->existing_print_logo->image_url);
        }
        if (isset($this->existing_app_logo)) {
            $this->saved_app_logo = Storage::url($this->existing_app_logo->image_url);
        }
    }

    public function render()
    {
        $salary_advances = SalaryAdvance::query()
            ->select('emp_id', 'name', 'amount', 'applicants_comment', 'first_approver_comment', 'final_approver_comment', 'status')
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's payslips, and they are not an employee
                $q->where('id', -1);
            })
            ->when(
                ! empty($this->status),
                fn (Builder $q) => $q->where('status', $this->status)
            )
            ->get();

        return view('livewire.employees.reports.salary-advance', compact('salary_advances'));
    }

    public function exportPdf()
    {
        $advances = SalaryAdvance::query()
            ->select('emp_id', 'name', 'amount', 'applicants_comment', 'first_approver_comment', 'final_approver_comment', 'status')
            ->orderByDesc('id')

            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's payslips, and they are not an employee
                $q->where('id', -1);
            })
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->status),
                fn (Builder $q) => $q->where('status', $this->status)
            )
            ->get();
        $pdfContent = Pdf::loadview('livewire.printables.salary-advances', [
            'advances' => $advances,
            'saved_print_logo' => $this->saved_print_logo,
            'print_logo' => $this->print_logo,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Salary Advances.pdf'
        );
    }

    public function exportExcel()
    {
        /** @var Collection|SalaryAdvance[] $advances */
        $advances = SalaryAdvance::query()
            ->select('emp_id', 'name', 'amount', 'applicants_comment', 'first_approver_comment', 'final_approver_comment', 'status')
            ->orderByDesc('id')
            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('salary_advances.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's payslips, and they are not an employee
                $q->where('id', -1);
            })
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->status),
                fn (Builder $q) => $q->where('status', $this->status)
            )
            ->get();

        $formattedAdvances = $advances->map(function ($advance) {
            $formattedAdvance = [
                'EPLOYEE ID' => $advance->emp_id,
                'EMPLOYEE NAME' => $advance->name,
                'AMOUNT' => $advance->amount,
                'APPLICANTS COMMENT' => $advance->applicants_comment,
                'FIRST APPROVER COMMENT' => $advance->first_approver_comment,
                'FINAL APPROVER COMMENT' => $advance->final_approver_comment,
                'STATUS' => $advance->status,
            ];

            return $formattedAdvance;
        });
        $filePath = storage_path('salary-advances.xlsx');

        (new FastExcel($formattedAdvances))->export($filePath);

        return response()->download($filePath, 'salary-advances.xlsx');
    }
}
