<?php

namespace App\Livewire\Employees\Leave;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveApprovers;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class EditLeaveApprover extends Component
{
    public $search;

    public $employee_id;

    public $request;

    public $approval_level;

    public $final_approver;

    public $comments;

    public $approver_department;

    public $approver_id;

    public $approver_name;

    public $employee;

    public $selectAll = false;

    public $users_data = [];

    public $selectedEmployees = [];

    public function mount($id)
    {
        $this->employee = LeaveApprovers::where('id', $id)->first();
        $this->approver_id = $this->employee->approver_id;
        $this->approver_name = $this->employee->approver_name;
        $this->approver_department = $this->employee->approver_department;
        $this->approval_level = $this->employee->approval_level;
        $this->final_approver = $this->employee->final_approver;
        $this->comments = $this->employee->comments;
        $this->request = $this->employee->request;
        $this->employee_id = $this->employee?->employee_id ?? null;
    }

    public function rules(): array
    {
        return [
            'approval_level' => 'required|string',
            'final_approver' => 'required|string',
            'comments' => 'string',
            'approver_department' => 'string',
            'approver_id' => 'string',
            'approver_name' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'approval_level.required' => 'Please select approval level',
            'final_approver.required' => 'Please select final approver',
            'comments.string' => 'Comments must be a string',
            'approver_department.string' => 'Approver department must be a string',
            'approver_id.string' => 'Approver ID must be a string',
            'approver_name.required' => 'Approver name is required',
        ];
    }

    public function toggleSelectAll()
    {
        $this->selectedEmployees = $this->selectAll
            ? array_fill_keys($this->getEmployeeIds(), true)
            : [];
    }

    private function getEmployeeIds()
    {
        $users = Leave::query()
            ->get();

        return collect($users)->pluck('employee_id')->toArray();
    }

    public function toggleSelectedEmployees()
    {
        $this->selectAll = false;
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

    public function render()
    {
        $this->users_data = Employee::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->get();

        $approver_ids = Employee::query()
            ->get();

        $departments = Department::query()
            ->get();

        $users = $this->users_data;

        return view('livewire.employees.leave.edit-leave-approver', compact('users', 'approver_ids', 'departments'));
    }

    public function store()
    {
        try {
            \DB::beginTransaction();
            $this->employee->approval_level = $this->approval_level;
            $this->employee->final_approver = $this->final_approver;
            $this->employee->request = $this->request;
            $this->employee->comments = $this->comments;
            $this->employee->approver_department = $this->approver_department;
            $this->employee->approver_id = $this->approver_id;
            $this->employee->approver_name = $this->approver_name;
            $this->employee->save();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('leave.approvers'))->with('message.success', 'Record saved successfully');
    }
}
