<?php

namespace App\Livewire\Payroll;

use App\Models\NhifSettings as NhifModel;
use Livewire\Component;

class NhifSettings extends Component
{
    public $lower_limit;

    public $upper_limit;

    public $deduction_percent;

    public $fields = [];

    public function mount()
    {
        $this->fields = [
            ['id' => null, 'lower_limit' => '', 'upper_limit' => 0,  'monthly_premium' => 0, 'uuid' => strval(\Str::uuid())],
        ];
    }

    public function render()
    {

        $nhifs = NhifModel::query()
            ->get();

        return view('livewire.payroll.settings.nhifsettings', compact('nhifs'));
    }

    protected $rules = [
        'first_lower_limit' => 'required|numeric',
        'first_upper_limit' => 'required|numeric',
        'second_lower_limit' => 'required|numeric',
        'second_upper_limit' => 'required|numeric',
        'third_lower_limit' => 'required|numeric',
        'third_upper_limit' => 'required|numeric',
        'fourth_lower_limit' => 'required|numeric',
        'fourth_upper_limit' => 'required|numeric',
        'fifth_lower_limit' => 'required|numeric',
        'fifth_upper_limit' => 'required|numeric',
        'sixth_lower_limit' => 'required|numeric',
        'sixth_upper_limit' => 'required|numeric',
        'seventh_lower_limit' => 'required|numeric',
        'seventh_upper_limit' => 'required|numeric',
        'eighth_lower_limit' => 'required|numeric',
        'eighth_upper_limit' => 'required|numeric',
        'ninth_lower_limit' => 'required|numeric',
        'ninth_upper_limit' => 'required|numeric',
        'tenth_lower_limit' => 'required|numeric',
        'tenth_upper_limit' => 'required|numeric',
        'eleventh_lower_limit' => 'required|numeric',
        'eleventh_upper_limit' => 'required|numeric',
        'twelve_lower_limit' => 'required|numeric',
        'tweleve_upper_limit' => 'required|numeric',
        'thirteenth_lower_limit' => 'required|numeric',
        'thirteenth_upper_limit' => 'required|numeric',
        'fourteenth_lower_limit' => 'required|numeric',
        'fourteenth_upper_limit' => 'required|numeric',
        'fifteenth_lower_limit' => 'required|numeric',
        'fifteenth_upper_limit' => 'required|numeric',
        'sixteenth_lower_limit' => 'required|numeric',
        'sixteenth_upper_limit' => 'required|numeric',
        'first_monthly_premium' => 'required|numeric',
        'second_monthly_premium' => 'required|numeric',
        'third_monthly_premium' => 'required|numeric',
        'fourth_monthly_premium' => 'required|numeric',
        'fifth_monthly_premium' => 'required|numeric',
        'sixth_monthly_premium' => 'required|numeric',
        'seventh_monthly_premium' => 'required|numeric',
        'eighth_monthly_premium' => 'required|numeric',
        'ninth_monthly_premium' => 'required|numeric',
        'tenth_monthly_premium' => 'required|numeric',
        'eleventh_monthly_premium' => 'required|numeric',
        'tweleveth_monthly_premium' => 'required|numeric',
        'thirteenth_monthly_premium' => 'required|numeric',
        'fourteenth_monthly_premium' => 'required|numeric',
        'fifteenth_premium' => 'required|numeric',
        'sixteenth_premium' => 'required|numeric',
    ];

    public function messages(): array
    {
        return [
            'first_lower_limit.required' => 'Lower Limit is required',
            'first_upper_limit.required' => 'Upper Limit is required',
        ];
    }

    public function store()
    {
        // Assuming $this->deduction_percent and $this->fields are already populated

        // Begin a database transaction
        \DB::beginTransaction();

        try {
            // Create a new NHIF record with the provided fields
            $new_nhif = NhifModel::create([
                // Add other fields as needed
            ]);

            // Create new fields for the NHIF record
            $new_nhif->fields()->createMany($this->fields);

            // Commit the transaction
            \DB::commit();

            return redirect(route('nhif-settings.list'))->with('message.success', 'Record saved successfully');
        } catch (\Exception $e) {
            // Roll back the transaction in case of any error
            \DB::rollBack();

            // Handle the error, log it, or re-throw it as needed
            return redirect()->back()->withInput()->with('message.error', 'An error occurred while saving the record');
        }
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, '' => '', 'lower_limit' => 0, 'upper_limit' => 0, 'monthly_premium' => 0, 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }
}
