<?php

namespace App\Livewire\Payroll\Settings;

use App\Models\BankSettings as Bank;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class BankSettings extends Component
{
    public $company;

    public $bank_name;

    public $bank_code;

    public $branch;

    public $branch_code;

    public $swift;

    public $created_by;

    public function render()
    {

        $staffs = DB::table('employees')->get();

        return view('livewire.payroll.settings.bank-settings', compact('staffs'));
    }

    public function store()
    {
        $new_bank = Bank::create([
            'company' => $this->company,
            'bank' => $this->bank_name,
            'bank_code' => $this->bank_code,
            'branch' => $this->branch,
            'branch_code' => $this->branch_code,
            'swift' => $this->swift,
            'created_by' => $this->created_by,
        ]);

        return redirect(route('banks.index'))->with('message.success', 'Bank Created Successfully');

        //     // DB::table('departments')->insert([
        //     //     'department' => $this->department,
        //     //     'created_at' => date('Y-m-d H:i:s'),
        //     //     'updated_at' => date('Y-m-d H:i:s'),
        //     // ]);
        //     return redirect(route('department'));
    }
}
