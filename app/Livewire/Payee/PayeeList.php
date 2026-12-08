<?php

namespace App\Livewire\Payee;

use App\Models\PayeeSettings as PayeeModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PayeeList extends Component
{
    public function render()
    {
        $payees = DB::table('payee_settings')->get();

        return view('livewire.payee.payee-list', compact('payees'));
    }

    public function delete($payee_id)
    {
        $pay_to_delete = PayeeModel::findOrFail($payee_id);
        $pay_to_delete->delete();

        return redirect(route('payee.index'))->with('message.success', 'Payee Deleted Successfully');
    }
}
