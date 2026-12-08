<?php

namespace App\Livewire\Payroll;

use App\Models\NssfSettings as NssfModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class NssfSettings extends Component
{
    public $lower_limit;

    public $upper_limit;

    public $deduction;

    public $deduction_type;

    public $deduction_percent;

    public function render()
    {

        $nssfs = DB::table('nssf_settings')->get();

        return view('livewire.payroll.settings.nssfsettings', compact('nssfs'));
    }

    public function store()
    {

        $new_nssf = NssfModel::create([
            'lower_limit' => $this->lower_limit,
            'upper_limit' => $this->upper_limit,
            'deduction_type' => $this->deduction_type,
            'deduction' => $this->deduction,
            'deduction_percent' => $this->deduction_percent,
        ]);

        $new_nssf->save();

        // // DB::table('departments')->insert([
        // //     'department' => $this->department,
        // //     'created_at' => date('Y-m-d H:i:s'),
        // //     'updated_at' => date('Y-m-d H:i:s'),
        // // ]);
        // return redirect(route('department'));
    }

    public function delete()
    {
        // NssfModel::find($this->nssf_id)->delete();
        dd('Delete is hit');
    }
}
