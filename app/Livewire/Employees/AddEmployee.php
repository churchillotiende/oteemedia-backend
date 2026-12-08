<?php

namespace App\Livewire\Employees;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AddEmployee extends Component
{
    public function render()
    {
        $users = DB::table('users')
            ->join('employees', 'users.rec_id', '=', 'employees.employee_id')
            ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.company')
            ->get();
        $userList = DB::table('users')->get();
        $permission_lists = DB::table('permission_lists')->get();

        return view('livewire.employees.view-employees', compact('users', 'userList', 'permission_lists'));
    }
}
