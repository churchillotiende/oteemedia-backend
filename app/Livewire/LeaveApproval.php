<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveApprovers;
use App\Models\SalaryAdvance;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class LeaveApproval extends Component
{
    public ?array $user_leave_permissions = [];

    public $search;

    public $request = -1;

    public $approval_level = -1;

    public $final_approver = -1;

    public $comments;

    public $approver_department = -1;

    public $approver_id;

    public $approver_name = -1;

    public $employee;

    public $selectAll = false;

    public $users_data = [];

    public $selectedEmployees = [];

    public $new_approver;

    public $approver;

    public function __construct()
    {
        // Initialize the $new_approver property as a new instance of LeaveApprovers
        // $this->new_approver = new LeaveApprovers();
    }

    public function rules(): array
    {
        return [
            'approval_level' => 'required|string',
            'final_approver' => 'required|string',
            'comments' => 'nullable|string',
            // 'approver_id' => 'nullable|string',
            'approver_name' => 'required|string',
        ];
    }

    public function mount(?int $id = null): void
    {
        $this->approver = $id ? LeaveApprovers::where('id', $id)->first() : new LeaveApprovers;
        $this->approver_id = $this->approver?->approver_id ?? -1;
        $this->approver_name = $this->approver?->approver_name;
        $this->approver_department = $this->approver?->approver_department;
        $this->approval_level = $this->approver?->approval_level;
        $this->final_approver = $this->approver?->final_approver;
        $this->comments = $this->approver?->comments;
        $this->request = $this->approver?->request;
        $selectedEmployeeIds = LeaveApprovers::where('approver_id', $this->approver_id)
            ->pluck('employee_id')
            ->toArray();

        // Set the selectedEmployees array based on the fetched employee ids
        foreach ($selectedEmployeeIds as $employeeId) {
            $this->selectedEmployees[$employeeId] = true;
        }

        $this->new_approver = new LeaveApprovers;
    }

    public function messages(): array
    {
        return [
            'approval_level.required' => 'Please select approval level',
            'final_approver.required' => 'Please select final approver',
            'comments.string' => 'Comments must be a string',
            'approver_id.string' => 'Approver ID must be a string',
            'approver_name.required' => 'Approver name is required',
        ];
    }

    public function render()
    {
        $this->users_data = Employee::query()
            ->orderByDesc('id')
            ->whereNull('deactivated_at')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->get();

        $approver_ids = Employee::query()
            ->get();

        $departments = Department::query()
            ->get();

        $users = $this->users_data;

        return view('livewire.leave-approval', compact('users', 'approver_ids', 'departments'));
    }

    // public function store()
    // {
    //     // $this->validate();

    //     // Extract selected employee IDs
    //     $selectedEmployeeIds = array_keys(array_filter($this->selectedEmployees));

    //     // Retrieve all employees with the selected IDs from the database
    //     $employees = Employee::query()
    //         ->whereIn('employee_id', $selectedEmployeeIds)
    //         ->whereNull('deactivated_at')
    //         ->get();

    //     // Loop through the retrieved employees
    //     foreach ($employees as $employee) {
    //         $employee_id = $employee->employee_id;
    //         $employee_name = $employee->name . ' ' . $employee->surname;
    //         $emp_id = $employee->emp_id;

    //         // Save employee details with approver instance
    //         $this->approver->request = $this->request;
    //         $this->approver->approval_level = $this->approval_level;
    //         $this->approver->final_approver = $this->final_approver;
    //         $this->approver->comments = $this->comments;
    //         $this->approver->approver_id = $this->approver_id;
    //         $this->approver->approver_name = $this->approver_name;
    //         $this->approver->employee_id = $employee_id;
    //         $this->approver->emp_id = $emp_id;
    //         $this->approver->employee_name = $employee_name;
    //         $this->approver->save();
    //     }

    //     // Redirect after saving
    //     return redirect(route('leave.approvers'))->with('success', 'Approvers added successfully');
    // }

    // public function store()
    // {
    //     // $this->validate();

    //     // Extract selected employee IDs
    //     $selectedEmployeeIds = array_keys(array_filter($this->selectedEmployees));

    //     // Retrieve all employees with the selected IDs from the database
    //     $employees = Employee::query()
    //         ->whereIn('employee_id', $selectedEmployeeIds)
    //         ->whereNull('deactivated_at')
    //         ->get();

    //     // Loop through the retrieved employees
    //     foreach ($employees as $employee) {
    //         $employee_id = $employee->employee_id;
    //         $employee_name = $employee->name . ' ' . $employee->surname;
    //         $emp_id = $employee->emp_id;

    //         // Use the existing Approver instance fetched in the mount method
    //         $approver = $this->approver;

    //         // Save employee details with the existing Approver instance
    //         $approver->request = $this->request;
    //         $approver->approval_level = $this->approval_level;
    //         $approver->final_approver = $this->final_approver;
    //         $approver->comments = $this->comments;
    //         $approver->approver_id = $this->approver_id;
    //         $approver->approver_name = $this->approver_name;
    //         $approver->employee_id = $employee_id;
    //         $approver->emp_id = $emp_id;
    //         $approver->employee_name = $employee_name;
    //         $approver->save();
    //     }

    //     // Redirect after saving
    //     return redirect(route('leave.approvers'))->with('success', 'Approvers added successfully');
    // }

    public function store()
    {
        $this->validate();
        try {
            \DB::beginTransaction();
            // Extract selected employee IDs
            $selectedEmployeeIds = array_keys(array_filter($this->selectedEmployees));

            // Retrieve all employees with the selected IDs from the database
            $employees = Employee::query()
                ->whereIn('id', $selectedEmployeeIds)
                ->whereNull('deactivated_at')
                ->get();

            // Ensure that $this->new_approver is initialized

            // Loop through the retrieved employees
            foreach ($employees as $employee) {
                $employee_id = $employee->id;
                $employee_name = $employee->name.' '.$employee->surname;
                $emp_id = $employee->emp_id;

                // Create a new instance of Approver for each employee
                $new_approver = new LeaveApprovers;

                // Set the properties of the new Approver instance
                $new_approver->request = $this->request;
                $new_approver->approval_level = $this->approval_level;
                $new_approver->final_approver = $this->final_approver;
                $new_approver->comments = $this->comments;
                $new_approver->approver_id = $this->approver_id;
                $new_approver->approver_name = $this->approver_name;
                $new_approver->employee_id = (string) $employee_id;
                $new_approver->emp_id = $emp_id;
                $new_approver->employee_name = $employee_name;

                // Save the new Approver instance
                $new_approver->save();
            }

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }
        // $this->validate();

        // Redirect after saving
        return redirect(route('leave.approvers'))->with('success', 'Approvers added successfully');
    }

    public function toggleSelectAll()
    {
        $this->selectedEmployees = $this->selectAll
            ? array_fill_keys($this->getEmployeeIds(), true)
            : [];
    }

    private function getEmployeeIds()
    {
        $users = Employee::query()
            ->get();

        return collect($users)->pluck('id')->toArray();
    }

    public function toggleSelectedEmployees()
    {
        $this->selectAll = false;
    }

    public function finalLeaveApproval()
    {
        if ($this->final_approver === 'YES') {
            $employeeIds = $this->selectedEmployees;

            foreach ($employeeIds as $employeeId => $isChecked) {
                if ($isChecked) {
                    if ($this->request === 'Leave') {
                        $leave = Leave::where('employee_id', $employeeId)->first();

                        if ($leave) {
                            $leave->status = 'Approved';
                            $leave->save();
                        }
                    }

                    if ($this->request === 'Salary Advance') {
                        $salary_advance = SalaryAdvance::where('employee_id', $employeeId)->first();

                        if ($salary_advance) {
                            $salary_advance->status = 'Approved';
                            $salary_advance->save();
                        }
                    }
                }
            }
        }
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'approver_id') {
            $user = Employee::where('id', $this->approver_id)->first();

            if ($user) {
                $this->approver_name = $user->name;
            } else {
                $this->approver_name = null;
            }
        }

        if ($propertyName === 'approver_name' && $this->approver_name) {
            $user = Employee::where('name', $this->approver_name)->first();

            if ($user) {
                $this->approver_id = $user->id;
            } else {
                $this->approver_id = null;
            }
        }
    }
}
