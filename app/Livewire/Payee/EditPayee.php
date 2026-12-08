<?php

namespace App\Livewire\Payee;

use App\Models\PayeeSettings as PayeeModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditPayee extends Component
{
    public $lower_limit;

    public $upper_limit;

    public $deduction;

    public $payee = '';

    public $deleteId;

    public $personal_relief;

    public function mount($id)
    {
        $this->deleteId = $id;
        $this->payee = PayeeModel::findOrFail($id);
        $this->lower_limit = $this->payee->lower_limit;
        $this->upper_limit = $this->payee->upper_limit;
        $this->deduction = $this->payee->deduction;
    }

    public function render()
    {

        $payees = DB::table('payee_settings')->get();

        return view('livewire.payee.edit-payee', compact('payees'));
    }

    protected $rules = [
        'lower_limit' => 'required|string',
        'upper_limit' => 'required|string',
        'deduction' => 'required|string',
        'personal_relief' => 'required|string',
    ];

    public function messages(): array
    {
        return [
            'lower_limit.required' => 'Lower Limit is required',
            'upper_limit.required' => 'Upper Limit is required',
            'deduction.required' => 'Deduction is required',
        ];
    }

    public function update()
    {
        $this->validate();

        $this->payee->lower_limit = $this->lower_limit;
        $this->payee->upper_limit = $this->upper_limit;
        $this->payee->deduction = $this->deduction;

        $this->payee->save();

        return redirect()->route('payee.index')->with('message.success', 'payee updated successfully');
    }
}
