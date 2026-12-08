<?php

namespace App\Livewire\Payroll;

use App\Models\NhifSettings;
use App\Models\NhifSettings as NhifModel;
use App\Models\NhifSettingsFields;
use Livewire\Component;

class EditNhif extends Component
{
    public $checkbox;

    public $deduction_percent;

    public $fields = [];

    public $nhif_fields;

    public $nhif;

    public function mount($id)
    {
        $this->nhif = NhifSettings::findOrFail($id);

        $this->deduction_percent = $this->nhif->deduction_percent;

        $this->loadFields();
    }

    public function loadFields()
    {
        $new_field = [['id' => null, 'lower_limit' => '', 'upper_limit' => '', 'uuid' => strval(\Str::uuid())]];
        $this->nhif_fields = NhifSettingsFields::query()
            ->where('nhif_setting_id', $this->nhif->id)
            ->get();

        $this->fields = count($this->nhif_fields) > 0
        ? $this->nhif_fields->map(fn (NhifSettingsFields $field) => [
            'id' => $field->id,
            'lower_limit' => $field->lower_limit,
            'upper_limit' => $field->upper_limit,
            'monthly_premium' => $field->monthly_premium,
            'uuid' => strval(\Str::uuid()),
        ])->toArray() : $new_field;

        // foreach ($this->nhif_fields as $field) {
        //     $this->fields[$field->id] = [
        //         'id' => $field->id,
        //         'lower_limit' => $field->lower_limit,
        //         'upper_limit' => $field->upper_limit,
        //         'monthly_premium' => $field->monthly_premium,
        //     ];
        // }
    }

    // public function updateFields()
    // {
    //     $nhif_fields = NhifSettingsFields::query()
    //         ->where('nhif_setting_id', $this->nhif->id)
    //         ->get();

    //     foreach ($nhif_fields as $field) {
    //         if (array_key_exists($field->id, $this->fields)) {
    //             $field->update([
    //                 'lower_limit' => $this->fields[$field->id]['lower_limit'],
    //                 'upper_limit' => $this->fields[$field->id]['upper_limit'],
    //                 'monthly_premium' => $this->fields[$field->id]['monthly_premium'],
    //             ]);

    //         }
    //         $this->loadFields();
    //     }

    // }

    public function updateFields()
    {
        foreach ($this->fields as $field) {
            $nhif_field = NhifSettingsFields::find($field['id']);
            if ($nhif_field) {
                $nhif_field->update([
                    'lower_limit' => $field['lower_limit'],
                    'upper_limit' => $field['upper_limit'],
                    'monthly_premium' => $field['monthly_premium'],
                ]);
            }
        }
        // Optionally, you can reload the fields after updating
        $this->loadFields();
    }

    public function render()
    {

        $nhifs = NhifModel::query()
            ->get();

        return view('livewire.payroll.settings.edit-nhif', compact('nhifs'));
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

    public function store()
    {
        try {
            \DB::beginTransaction();
            $this->nhif->updateOrCreate([
                'deduction_percent' => $this->deduction_percent,
            ]);
            $this->updateFields();

            \DB::commit();

        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect(route('nhif-settings.list'))->with('message.success', 'Record saved successfully');
    }
}
