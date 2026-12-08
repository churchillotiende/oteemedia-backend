<?php

namespace App\Livewire\BankAccount;

use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\BankBranch;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditBankAccount extends Component
{
    public $account_name;

    public $bank_id;

    public $account_number;

    public $branch_id;

    public $bankAccount;

    public $banks = [];

    public $branches = [];

    public function mount(?int $id = null): void
    {
        $this->bankAccount = $id ? BankAccount::findOrFail($id) : new BankAccount;

        $this->banks = Bank::all();
        $this->branches = BankBranch::all();
        $this->account_name = $this->bankAccount->account_name;
        $this->bank_id = $this->bankAccount->bank_id;
        $this->account_number = $this->bankAccount->account_number;
        $this->branch_id = $this->bankAccount->branch_id;
    }

    public function rules(): array
    {
        return [
            'bank_id' => 'required|integer',
            'branch_id' => 'required|integer',
            'account_name' => 'required|string',
            'account_number' => 'required|string',

        ];
    }

    public function messages(): array
    {
        return [
            'bank_id.required' => 'This field is required',
            'branch_id.required' => 'This field is required',
            'account_name.required' => 'This field is required',
            'account_number.required' => 'This field is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $this->bankAccount->account_name = $this->account_name;
            $this->bankAccount->bank_id = $this->bank_id;
            $this->bankAccount->account_number = $this->account_number;
            $this->bankAccount->branch_id = $this->branch_id;
            $this->bankAccount->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('bank-accounts.index')->with('message.success', 'Record saved successfully!');
    }

    public function render()
    {
        return view('livewire.bank-account.edit-bank-account');
    }

    public function updated($index)
    {
        $this->branches = BankBranch::where('bank_id', $this->bank_id)->get();
    }
}
