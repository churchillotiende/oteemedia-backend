<?php

namespace App\Livewire\Payroll;

use App\Models\NssfSettings as NssfModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditNssf extends Component
{
    public $first_lower_limit;

    public $first_upper_limit;

    public $second_lower_limit;

    public $first_employer_contribution;

    public $first_employee_contribution;

    public $second_employer_contribution;

    public $second_employee_contribution;

    public $deduction_percent;

    public $nssf;

    public function mount($id)
    {
        $this->nssf = NssfModel::findOrFail($id);
        $this->first_lower_limit = $this->nssf->first_lower_limit;
        $this->first_upper_limit = $this->nssf->first_upper_limit;
        $this->second_lower_limit = $this->nssf->second_lower_limit;
        $this->first_employer_contribution = $this->nssf->first_employer_contribution;
        $this->first_employee_contribution = $this->nssf->first_employee_contribution;
        $this->second_employer_contribution = $this->nssf->second_employer_contribution;
        $this->second_employee_contribution = $this->nssf->second_employee_contribution;
        $this->deduction_percent = $this->nssf->deduction_percent;
    }

    public function render()
    {

        $nssfs = DB::table('nssf_settings')->get();

        return view('livewire.payroll.settings.edit-nssf', compact('nssfs'));
    }

    protected $rules = [
        'first_lower_limit' => 'required|numeric',
        'first_upper_limit' => 'required|numeric',
        'second_lower_limit' => 'required|numeric',
        'first_employer_contribution' => 'required|numeric',
        'first_employee_contribution' => 'required|numeric',
        'second_employer_contribution' => 'required|numeric',
        'second_employee_contribution' => 'required|numeric',
    ];

    // public function messages(): array
    // {
    //     return [
    //         'lower_limit.required' => 'Lower Limit is required',
    //         'upper_limit.required' => 'Upper Limit is required',
    //         'deduction_type.required' => 'Deduction Type is required',
    //         'deduction.required' => 'Deduction is required',
    //     ];
    // }

    public function update()
    {
        // $this->validate();

        try {
            \DB::beginTransaction();
            $this->nssf->first_lower_limit = $this->first_lower_limit;
            $this->nssf->first_upper_limit = $this->first_upper_limit;
            $this->nssf->second_lower_limit = $this->second_lower_limit;
            $this->nssf->first_employer_contribution = $this->first_employer_contribution;
            $this->nssf->first_employee_contribution = $this->first_employee_contribution;
            $this->nssf->second_employer_contribution = $this->second_employer_contribution;
            $this->nssf->second_employee_contribution = $this->second_employee_contribution;
            $this->nssf->deduction_percent = $this->deduction_percent;

            $this->nssf->save();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect()->route('nssfsettings')->with('message.success', 'NSSF Updated Successfully');
    }

    public function delete(int $id)
    {
        $nssf_to_be_deleted = NssfModel::findOrFail($id);

        $nssf_to_be_deleted->delete();

        return redirect()->route('nssfsettings')->with('message.success', 'NSSF Updated Successfully');
    }
}
