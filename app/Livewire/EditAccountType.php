<?php

namespace App\Livewire;

use App\Models\AccountType;
use Livewire\Component;

class EditAccountType extends Component
{
    public $accountTypeId;

    public $name;

    public $category;

    public function mount($id)
    {
        $accountType = AccountType::where('id', $id)->first();

        $this->accountTypeId = $accountType->id;
        $this->name = $accountType->name;
        $this->category = $accountType->category;
    }

    public function submit()
    {
        // $this->validate([
        //     'name' => 'required',
        //     'category' => 'required',
        // ]);

        $accountType = AccountType::where('id', $this->accountTypeId)->first();
        $accountType->name = $this->name;
        $accountType->category = $this->category;
        $accountType->update();

        session()->flash('success', 'Account Type has beeen updated successfully');

        return redirect()->route('account-type.index');
    }

    public function render()
    {
        return view('livewire.account_type.edit-account-type');
    }
}
