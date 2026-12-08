<?php

namespace App\Livewire\Employees;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Profile extends Component
{
    public $rec_id;

    public function mount($rec_id)
    {
        $this->rec_id = $rec_id;
    }

    public function render()
    {
        $users = DB::table('profile_information')
            ->join('users', 'users.rec_id', '=', 'profile_information.rec_id')
            ->select('profile_information.*', 'users.*')
            ->where('profile_information.rec_id', '=', $this->rec_id)
            ->first();
        $user = DB::table('employees')->where('id', $this->rec_id)->get();

        return view('livewire.employees.profile', compact('user'));
    }
}
