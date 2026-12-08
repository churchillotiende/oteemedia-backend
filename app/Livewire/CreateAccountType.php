<?php

namespace App\Livewire;

use App\Models\AccountType;
use Livewire\Component;

class CreateAccountType extends Component
{
    public $name = '';

    public $category = '';

    public function submit()
    {
        // $this->validate([
        //     'name' => 'required',
        //     'category' => 'required',
        // ]);
        $accountType = AccountType::create(
            $this->only(['name', 'category'])
        );
        session()->flash('success', 'Account Type created successfully!');

        return redirect()->route('account-type.index');
    }

    public function render()
    {
        return view('livewire.account_type.create-account-type');
    }
}
