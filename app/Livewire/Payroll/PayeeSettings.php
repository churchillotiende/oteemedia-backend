<?php

namespace App\Livewire\Payroll;

use App\Models\PayeeSettings as Payee;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PayeeSettings extends Component
{
    public $company;

    public $lower_limit;

    public $upper_limit;

    public $deduction;

    public $highest_band;

    public $tfr_with_housing;

    public $tfr_without_housing;

    public $validate_from;

    public $validate_to;

    public $created_by;

    public $last_update_date;

    public function render()
    {

        $payees = DB::table('payee_settings')->get();

        return view('livewire.payroll.settings.payee-settings', compact('payees'));
    }

    public function store()
    {
        // dd($this->lower_limit);
        // $this->validate([
        //     // 'company'=>'string',
        //     'lower_limit'=>'string',
        //     'upper_limit'=>'string',
        //     'deduction'=>'string',
        //     // 'highest_band'=>'string',
        //     'tfr_with_housing'=>'string',
        //     'tfr_without_housing'=>'string',
        //     'validate_from'=>'string',
        //     'validate_to'=>'string',
        //     // 'created_by '=>'string',
        //     // 'last_update_date'=>'string',
        // ]);

        $new_payee_setting = Payee::create([
            'company' => 'oteelabs',
            'lower_limit' => $this->lower_limit,
            'upper_limit' => $this->upper_limit,
            'deduction' => $this->deduction,
            'highest_band' => 'highest_band',
            'tfr_with_housing' => $this->tfr_with_housing,
            'tfr_without_housing' => $this->tfr_without_housing,
            'validate_from' => $this->validate_from,
            'validate_to' => $this->validate_to,
            // 'created_by '=>'created',
            'last_updated_date' => 'last_updated_date',
        ]);

        // dd($new_payee_setting);

        $new_payee_setting->save();

        return redirect(route('payee.index'))->with('message.success', 'Payee Record added successfully');

        // return redirect(route('payeesettings'));
    }
}
