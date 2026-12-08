<?php

namespace App\Livewire\Payroll\Settings;

use App\Models\NssfSettings as NssfModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class NssfSettings extends Component
{
    public $first_lower_limit;

    public $first_upper_limit;

    public $second_lower_limit;

    public $first_employer_contribution;

    public $first_employee_contribution;

    public $second_employer_contribution;

    public $second_employee_contribution;

    public function rules(): array
    {
        return [
            'first_lower_limit' => 'required|numeric',
            'first_upper_limit' => 'required|numeric',
            'second_lower_limit' => 'required|numeric',
            'first_employer_contribution' => 'required|numeric',
            'first_employee_contribution' => 'required|numeric',
            'second_employer_contribution' => 'required|numeric',
            'second_employee_contribution' => 'required|numeric',
        ];
    }

    public function render()
    {

        $nssfs = DB::table('nssf_settings')->get();

        return view('livewire.payroll.settings.nssfsettings', compact('nssfs'));
    }

    public function store()
    {
        // $this->validate();

        $new_nssf = NssfModel::create([
            'first_lower_limit' => $this->first_lower_limit,
            'first_upper_limit' => $this->first_upper_limit,
            'second_lower_limit' => $this->second_lower_limit,
            'first_employer_contribution' => $this->first_employer_contribution,
            'first_employee_contribution' => $this->first_employee_contribution,
            'second_employer_contribution' => $this->second_employer_contribution,
            'second_employee_contribution' => $this->second_employer_contribution,
        ]);

        return redirect(route('nssfsettings'))->with('message.success', 'Nssf Setting Added Successfully');
    }

    public function delete($id)
    {
        $nssf = NssfModel::where('id', $id)
            ->first();
        if ($nssf) {
            $nssf->delete();
            session()->flash('success', 'Record deleted successfully.');
        } else {
            session()->flash('error', 'Record not found.');
        }

    }
}
