<?php

namespace App\Livewire\Payroll;

use App\Models\BankSettings as BankModel;
use Livewire\Component;

class Banks extends Component
{
    public function render()
    {
        $banks = BankModel::get();

        return view('livewire.payroll.banks', compact('banks'));
    }

    public function delete($id)
    {
        $bank_to_be_deleted = BankModel::findOrFail($id);
        $bank_to_be_deleted->delete();

        return redirect(route('banks.index'))->with('message.success', 'Bank Deleted Successfully');
    }
}
