<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\PayrollYear;
use Illuminate\Validation\Rule;
use Livewire\Component;

class EditPayrollYear extends Component
{
    public $name;

    public $payroll_year;

    public function mount(?int $id = null): void
    {
        $this->payroll_year = $id ? PayrollYear::findOrFail($id) : new PayrollYear;
        $this->name = $this->payroll_year->year;
    }

    protected $rules = [

        'name' => 'required|string',
    ];

    // public function updatedName($value)
    // {
    //     $this->validateOnly('name', [
    //         'name' => [
    //             'required',
    //             'string',
    //             Rule::unique('payroll_years')->ignore($this->payroll_year->id),
    //             function ($attribute, $value, $fail) {
    //                 $lastYear = PayrollYear::orderBy('year', 'desc')->first();
    //                 if ($lastYear && $value != $lastYear->year + 1) {
    //                     $fail('The year must be one greater than the last year in the database.');
    //                 }
    //             },
    //         ],
    //     ]);
    // }

    public function render()
    {
        return view('livewire.employees.settings.edit-payroll-year');
    }

    public function store()
    {

        $this->validate();

        try {
            \DB::beginTransaction();
            $this->payroll_year->year = $this->name;
            $this->payroll_year->save();
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('p-years.index'))->with('message.success', 'Record saved successfully');
    }
}
