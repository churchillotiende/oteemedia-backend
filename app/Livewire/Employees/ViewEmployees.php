<?php

namespace App\Livewire\Employees;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Employees\Settings\Gender;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ViewEmployees extends Component
{
    public $name;

    public $email;

    public $birthDate;

    public $gender_id;

    public $phone;

    public ?Department $department;

    public $employee_id;

    public $company;

    public ?Collection $departments;

    public ?Collection $genders;

    public ?int $department_id;

    use WithPagination;

    #[Url]
    public ?string $search;

    // public function mount(Department $department, Gender $gender)
    // {
    //     $this->departments = Department::query()
    //         ->whereHas('employee', function (Builder $q) use ($department) {
    //             $q->where('department_id', $department->id);
    //         })
    //         ->orderBy('name')
    //         ->get()
    //         ->map(function (Department $department) {
    //             return [
    //                 'id' => $department->id,
    //                 'name' => $department->name,
    //             ];
    //         });

    //     $this->genders = Gender::query()
    //         ->whereHas('employee', function (Builder $q) use ($gender) {
    //             $q->where('gender_id', $gender->id);
    //         })
    //         ->orderBy('name')
    //         ->get()
    //         ->map(function (Gender $gender) {
    //             return [
    //                 'id' => $gender->id,
    //                 'name' => $gender->name,
    //             ];
    //         });
    // }

    public function mount()
    {
        $this->departments = Department::query()->get();
        $this->genders = Gender::query()->get();
    }

    public function render()
    {
        $users = Employee::query()
            ->with(['department:id,name', 'gender:id,name'])
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->email),
                fn (Builder $q) => $q->where('email', $this->email)
            )
            ->when(
                ! empty($this->phone),
                fn (Builder $q) => $q->where('phone', $this->phone)
            )
            ->when(
                ! empty($this->department_id),
                fn (Builder $q) => $q->where('department_id', 'like', "%{$this->department_id}%")
            )
            ->when(
                ! empty($this->gender_id),
                fn (Builder $q) => $q->where('gender_id', 'like', "%{$this->gender_id}%")
            )
            ->paginate(10);

        return view('livewire.employees.view-employees', compact('users'));
    }

    public function employee_profile()
    {
        return view('livewire.employees.profile');
    }

    // public function store()
    // {
    //     $validation = $this->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email',
    //         'birthDate' => 'required|string|max:255',
    //         'gender' => 'required|string|max:255',
    //         'employee_id' => 'required|string|max:255',
    //         'company' => 'required|string|max:255',
    //     ]);

    //     $new_employee = Employee::create([
    //         'name' => $this->name,
    //         'email' => $this->email,
    //         'birth_date' => $this->birthDate,
    //         'gender' => $this->gender,
    //         'employee_id' => $this->employee_id,
    //         'company' => $this->company,
    //     ]);
    //     $new_employee->save();

    //     return redirect(route('employees.view-employees'));
    // }

    public function delete($id)
    {
        $employee = DB::table('employees')->where('id', $id);
        $employee->delete();

        return redirect(route('employees.view-employees'))->with('message.success', 'Employee Deleted Successfully');
    }
}
