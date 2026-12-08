<?php

namespace App\Livewire\Employees;

use App\Models\Employee;
use App\Models\User;
use Livewire\Component;

class EditDisabled extends Component
{
    public $name;

    public $surname;

    public $email;

    public $birthDate;

    public $gender = -1;

    public $emp_id;

    public $phone;

    public $designation = -1;

    public $department = -1;

    public $employee;

    public $deactivated = false;

    public $national_id;

    public $marital_status_id;

    public $reason_for_disabling;

    public $date;

    public $user;

    public function mount($id)
    {
        $this->employee = Employee::with(['jobDetail', 'bankDetails', 'nextofkin', 'statutory', 'document'])->findorfail($id);
        $this->name = $this->employee->name;
        $this->surname = $this->employee->surname;
        $this->email = $this->employee->email;
        $this->birthDate = $this->employee->birthDate;
        $this->gender = $this->employee->gender;
        $this->emp_id = $this->employee->emp_id;
        $this->phone = $this->employee->phone;
        $this->deactivated = (bool) $this->employee->deactivated_at;
        $this->national_id = $this->employee->national_id;
        $this->marital_status_id = $this->employee->marital_status_id;
        $this->date = $this->employee->date_disabled;
        $this->reason_for_disabling = $this->employee->reason_why_disabled;
    }

    public function updatedDeactivated()
    {
        // Debugging output
        \Log::debug('Deactivated value:', ['deactivated' => $this->deactivated]);

        // Update employee's deactivated_at and other fields
        $this->employee->deactivated_at = $this->deactivated ? now() : null;
        $this->employee->reason_why_disabled = $this->reason_for_disabling;
        $this->employee->date_disabled = $this->date;

        // Save the employee
        $this->employee->save();

        // Find the associated user
        $user = User::query()->where('employee_id', $this->employee->id)->first();

        if ($this->deactivated === true) {
            // Soft delete the user if the employee is deactivated
            $user ? $user->deleted_at = now() : null;
            $user ? $user->password_invalidated_at = now() : null;
            if ($user) {
                $user->save();
            }
        } else {
            // Debugging output
            $user = User::onlyTrashed()->where('employee_id', $this->employee->id)
                ->whereNotNull('deleted_at')
                ->first();
            \Log::debug('Restoring user:', ['user' => $user]);
            // Restore the user if the employee is reactivated
            if ($user) {
                $user->deleted_at = null;
                $user->save();
            } else {
                \Log::debug('User not found for reactivation:', ['employee_id' => $this->employee->id]);
            }
        }

        return redirect(route('disabled.edit', ['id' => $this->employee->id]))->with('message.success', 'Employee updated successfully!');
    }

    public function render()
    {
        return view('livewire.employees.edit-disabled');
    }
}
