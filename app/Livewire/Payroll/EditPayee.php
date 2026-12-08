<?php

namespace App\Livewire\Payroll;

use App\Models\NssfSettings as NssfModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditPayee extends Component
{
    public $lower_limit;

    public $upper_limit;

    public $deduction_type;

    public $deduction;

    public $nssf = '';

    public function mount($id)
    {
        $this->nssf = NssfModel::findOrFail($id);
        $this->lower_limit = $this->nssf->lower_limit;
        $this->upper_limit = $this->nssf->upper_limit;
        $this->deduction_type = $this->nssf->deduction_type;
        $this->deduction = $this->nssf->deduction;
    }

    public function render()
    {

        $nssfs = DB::table('nssf_settings')->get();

        return view('livewire.payroll.settings.edit-nssf', compact('nssfs'));
    }

    protected $rules = [
        'lower_limit' => 'required|string',
        'upper_limit' => 'required|string',
        'deduction_type' => 'required|string',
        'deduction' => 'required|string',
    ];

    public function messages(): array
    {
        return [
            'lower_limit.required' => 'Lower Limit is required',
            'upper_limit.required' => 'Upper Limit is required',
            'deduction_type.required' => 'Deduction Type is required',
            'deduction.required' => 'Deduction is required',
        ];
    }

    public function update()
    {
        $this->validate();

        $this->nssf->lower_limit = $this->lower_limit;
        $this->nssf->upper_limit = $this->upper_limit;
        $this->nssf->deduction_type = $this->deduction_type;
        $this->nssf->deduction = $this->deduction;

        $this->nssf->save();

        return redirect()->route('nssfsettings')->with('message.success', 'nssf edited saved successfully');
    }
}
