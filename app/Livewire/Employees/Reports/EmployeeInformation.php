<?php

namespace App\Livewire\Employees\Reports;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Rap2hpoutre\FastExcel\FastExcel;

class EmployeeInformation extends Component
{
    public $name;

    public $email;

    public $birthDate;

    public $gender_id;

    public $employee_id;

    public $company;

    public $department_id;

    public $designation_id;

    use WithPagination;

    #[Url]
    public ?string $search;

    public $selectedUsers = [];

    public ?bool $selectAll;

    public $designations;

    public $departments;

    public function render()
    {
        $users = Employee::query()
            ->with(['department:id,name', 'gender:id,name', 'designation:id,name'])
            ->orderByDesc('id')
            ->whereNull('deactivated_at')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )

            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('email', $this->email)
            )
            ->when(
                ! empty($this->department_id),
                fn (Builder $q) => $q->where('department_id', $this->department_id)
            )
            ->when(
                ! empty($this->designation_id),
                fn (Builder $q) => $q->where('designation_id', $this->designation_id)
            )
            ->paginate(10);

        return view('livewire.employees.reports.employee-information', compact('users'));
    }

    public function mount()
    {
        $this->designations = Designation::query()
            ->select('id', 'name')
            ->get();

        $this->departments = Department::query()
            ->select('id', 'name')
            ->get();
    }

    public function employee_profile()
    {
        return view('livewire.employees.profile');
    }

    public function delete($id)
    {
        $employee = DB::table('employees')->where('id', $id);
        $employee->delete();

        return redirect(route('employees.view-employees'))->with('message.success', 'Employee Deleted Successfully');
    }

    private function getEmployeeIds()
    {
        $users = Employee::query()
            ->get();

        return collect($users)->pluck('id')->toArray();
    }

    public function toggleSelectAll()
    {
        $this->selectedUsers = $this->selectAll
            ? array_fill_keys($this->getEmployeeIds(), true)
            : [];
    }

    public function toggleSelectedEmployees()
    {
        $this->selectAll = false;
    }

    public function exportExcel()
    {
        $employees = Employee::whereIn('id', array_keys($this->selectedUsers))
            ->whereNull('deactivated_at')
            ->with('gender', 'designation', 'department')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )

            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('email', $this->email)
            )
            ->when(
                ! empty($this->department_id),
                fn (Builder $q) => $q->where('department_id', $this->department_id)
            )
            ->when(
                ! empty($this->designation_id),
                fn (Builder $q) => $q->where('designation_id', $this->designation_id)
            )
            ->get();

        $formattedUsers = $employees->map(function ($employee) {
            return [
                'EMP ID' => $employee->emp_id,
                'NAME' => $employee->name,
                'SURNAME' => $employee->surname,
                'EMAIL' => $employee->email,
                'PHONE' => $employee->phone,
                'GENDER' => $employee->gender->name ?? null,
                'DESIGNATION' => $employee->designation->name ?? null,
                'DEPARTMENT' => $employee->department->name ?? null,
            ];
        });

        $filePath = storage_path('employee-information.xlsx');

        (new FastExcel($formattedUsers))->export($filePath);

        return response()->download($filePath, 'employee-information.xlsx');
    }

    public function exportEmployeesPdf()
    {
        $employees = Employee::whereIn('id', array_keys($this->selectedUsers))
            ->whereNull('deactivated_at')
            ->with('gender', 'designation', 'department')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )

            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('email', $this->email)
            )
            ->when(
                ! empty($this->department_id),
                fn (Builder $q) => $q->where('department_id', $this->department_id)
            )
            ->when(
                ! empty($this->designation_id),
                fn (Builder $q) => $q->where('designation_id', $this->designation_id)
            )
            ->get();

        $pdfContent = Pdf::loadView('livewire.printables.employees', [
            'users' => $employees,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Employees.pdf'
        );
    }
}
