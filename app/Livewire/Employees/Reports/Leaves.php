<?php

namespace App\Livewire\Employees\Reports;

use App\Models\Entitlement;
use App\Models\Leave;
use App\Models\LogoSetting;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Rap2hpoutre\FastExcel\FastExcel;

class Leaves extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public $leave_type;

    public $created_at;

    public $status;

    public $print_logo;

    public $app_logo;

    public $existing_app_logo;

    public $existing_print_logo;

    public $saved_print_logo;

    public $saved_app_logo;

    public ?Collection $leaveTypes;

    public ?Collection $statuses;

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

        $this->leaveTypes = Leave::query()
            ->whereNotNull('leave_type')
            ->select('leave_type')
            ->distinct()
            ->get();

        $this->statuses = Leave::query()
            ->whereNotNull('status')
            ->select('status')
            ->distinct()
            ->get();
    }

    public function render()
    {
        $leaves = Leave::query()
            ->orderByDesc('id')
            ->accessControlled()
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )

            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('leave_type', $this->leave_type)
            )
            ->when(
                ! empty($this->created_at),
                fn (Builder $q) => $q->where('created_at', $this->created_at)
            )
            ->when(
                ! empty($this->status),
                fn (Builder $q) => $q->where('status', $this->status)
            )
            ->paginate(10);

        $entitlements = Entitlement::query()
            ->get();

        return view('livewire.employees.reports.leaves', compact('leaves'));
    }

    public function exportLeavesPdf()
    {
        $leaves = Leave::query()
            ->select('emp_id', 'employee', 'leave_type', 'created_at', 'status', 'employee_id', 'approver_comment', 'final_approver_comment', 'no_of_days', 'comments', 'start_date', 'end_date')
            ->orderByDesc('id')
            ->when(! \Auth::user()->hasPermissionTo('leaves.view') && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('leaves.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's leave requests, and they are not an employee
                $q->where('id', -1);
            })
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('leave_type', $this->leave_type)
            )
            ->when(
                ! empty($this->created_at),
                fn (Builder $q) => $q->where('created_at', $this->created_at)
            )
            ->when(
                ! empty($this->status),
                fn (Builder $q) => $q->where('status', $this->status)
            )
            ->get();
        $pdfContent = Pdf::loadview('livewire.printables.leaves', [
            'leaves' => $leaves,
            'saved_print_logo' => $this->saved_print_logo,
            'print_logo' => $this->print_logo,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Leaves.pdf'
        );
    }

    public function exportExcel()
    {
        /** @var Collection|Leave[] $leaves */
        $leaves = Leave::query()
            ->select('emp_id', 'employee', 'leave_type', 'created_at', 'status', 'employee_id', 'approver_comment', 'final_approver_comment', 'no_of_days', 'comments', 'start_date', 'end_date')
            ->orderByDesc('id')
            ->when(! \Auth::user()->hasPermissionTo('leaves.view') && Gate::check('do-employee-actions'), function (Builder $q) {

                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('employee_id', $user->employee->id);
            })
            ->when((! Auth::user()->hasPermissionTo('leaves.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's leave requests, and they are not an employee
                $q->where('id', -1);
            })
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('leave_type', $this->leave_type)
            )
            ->when(
                ! empty($this->created_at),
                fn (Builder $q) => $q->where('created_at', $this->created_at)
            )
            ->when(
                ! empty($this->status),
                fn (Builder $q) => $q->where('status', $this->status)
            )
            ->get();

        $formattedLeaves = $leaves->map(function ($leave) {
            $formattedLeave = [
                'EPLOYEE ID' => $leave->emp_id,
                'EMPLOYEE NAME' => $leave->employee,
                'LEAVE TYPE' => $leave->leave_type,
                'FROM' => $leave->start_date,
                'TO' => $leave->end_date,
                'APPLICATION DATE' => $leave->created_at,
                'LEAVE REASON' => $leave->comments,
                'STATUS' => $leave->status,
            ];

            return $formattedLeave;
        });
        $filePath = storage_path('leaves.xlsx');

        (new FastExcel($formattedLeaves))->export($filePath);

        return response()->download($filePath, 'leaves.xlsx');
    }
}
