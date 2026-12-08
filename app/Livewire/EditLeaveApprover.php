<?php

namespace App\Livewire;

use Livewire\Component;

class EditLeaveApprover extends Component
{
    public function render()
    {
        return view('livewire.edit-leave-approver');
    }

    public function store()
    {
        dd('Hit');
    }
}
