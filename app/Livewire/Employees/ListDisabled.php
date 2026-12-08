<?php

namespace App\Livewire\Employees;

use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Rap2hpoutre\FastExcel\FastExcel;

class ListDisabled extends Component
{
    use WithPagination;

    public $name;

    public $email;

    public $birthDate;

    public $gender;

    public $employee_id;

    public $company;

    public $department;

    public $designation;

    public $selectedUsers = [];

    use WithPagination;

    #[Url]
    public ?string $search;

    public $print_logo;

    public $app_logo;

    public $existing_app_logo;

    public $existing_print_logo;

    public $saved_print_logo;

    public $saved_app_logo;

    public ?bool $selectAll;

    public function render()
    {
        $users = Employee::query()
            ->orderByDesc('id')
            ->whereNotNull('deactivated_at')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('email', $this->email)
            )
            ->when(
                ! empty($this->department),
                fn (Builder $q) => $q->where('department', $this->department)
            )
            ->when(
                ! empty($this->designation),
                fn (Builder $q) => $q->where('designation', $this->designation)
            )
            ->paginate(10);

        return view('livewire.employees.list-disabled', compact('users'));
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
        $users = Employee::query()
            ->whereIn('id', array_keys($this->selectedUsers))
            ->whereNotNull('deactivated_at')
            ->select('emp_id', 'name', 'surname', 'email', 'date_disabled', 'reason_why_disabled')
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->department),
                fn (Builder $q) => $q->where('department', $this->department)
            )
            ->when(
                ! empty($this->designation),
                fn (Builder $q) => $q->where('designation', $this->designation)
            )
            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('email', $this->email)
            )
            ->get();

        // Transform column names to uppercase and replace underscores with spaces
        $formattedUsers = $users->map(function ($user) {
            $formattedUser = [];
            foreach ($user->getAttributes() as $key => $value) {
                $formattedKey = \Str::upper(str_replace('_', ' ', $key));
                $formattedUser[$formattedKey] = $value;
            }

            return $formattedUser;
        });

        // Specify the export file path
        $filePath = storage_path('employee-information.xlsx');

        // Export the users to Excel
        (new FastExcel($formattedUsers))->export($filePath);

        // You can also return a response to trigger a download
        return response()->download($filePath, 'employee-information.xlsx');
    }

    public function exportEmployeesPdf()
    {
        $users = Employee::query()
            ->select('emp_id', 'name', 'surname', 'email', 'date_disabled', 'deactivated_at', 'reason_why_disabled')
            ->whereNotNull('deactivated_at')
            ->whereIn('id', array_keys($this->selectedUsers))
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->department),
                fn (Builder $q) => $q->where('department', $this->department)
            )
            ->when(
                ! empty($this->designation),
                fn (Builder $q) => $q->where('designation', $this->designation)
            )
            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('email', $this->email)
            )
            ->get();
        $pdfContent = Pdf::loadView('livewire.printables.disabled-employees', [
            'users' => $users,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'DISABLED EMPLOYEES.pdf'
        );
    }
}
