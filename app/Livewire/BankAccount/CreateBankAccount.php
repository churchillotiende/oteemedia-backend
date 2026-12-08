<?php

namespace App\Livewire\BankAccount;

use App\Models\BankAccount;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateBankAccount extends Component
{
    public $account_name;

    public $bank;

    public $account_number;

    public $branch;

    public $user_id;

    public function submit()
    {
        $data = $this->validate([
            'account_name' => 'required|string',
            'bank' => 'required|string',
            'account_number' => 'required|string',
            'branch' => 'required|string',
        ]);

        $data['user_id'] = auth()->user()->id;

        try {
            DB::beginTransaction();
            $bankAccount = BankAccount::create($data);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
        session()->flash('success', 'Bank Account created successfully!');

        return redirect()->route('bank-accounts.index');
    }

    public function render()
    {
        return view('livewire.bank-account.create-bank-account');
    }
}
