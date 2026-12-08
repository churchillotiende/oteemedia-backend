<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Knowledgebase\Appraisal;
use App\Models\Knowledgebase\Appraisals\AppraisalFieldType;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use App\Models\Knowledgebase\Appraisals\EmployeeAppraisalField;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditStaffEvaluation extends Component
{
    use WithFileUploads;

    public ?int $appraisal_template_id = -1;

    public ?AppraisalTemplate $selected_template;

    public ?Appraisal $appraisal;

    public $fields;

    public ?bool $deactivated_at;

    public $logged_in_employee;

    public ?string $subject;

    #[Computed()]
    public function appraisalTemplates(): Collection
    {
        return AppraisalTemplate::query()
            ->select('id', 'subject')
            ->orderBy('subject')
            ->get();
    }

    public function rules(): array
    {
        return [
            'appraisal_template_id' => 'required|integer|min:1|exists:appraisal_templates,id',
            'deactivated_at' => 'nullable|boolean',

        ];
    }

    public function messages(): array
    {
        return [
            'appraisal_template_id.min' => 'Select an appraisal template',
        ];
    }

    public function mount(?int $appraisal_id = null)
    {
        $this->appraisal = $appraisal_id
            ? Appraisal::with('fields.templateField', 'template.sections.subSections.appraisalFields')
                ->findOrFail($appraisal_id)
            : new Appraisal;

        $this->appraisal_template_id = $this->appraisal->appraisal_template_id ? $this->appraisal->appraisal_template_id : -1;
        $this->subject = $this->appraisal->subject;
        $this->selected_template = $this->appraisal->template ?? null;
        $this->deactivated_at = (bool) $this->appraisal->deactivated_at;

        $this->populate_fields_from_appraisal();
    }

    public function populate_fields_from_appraisal(): void
    {
        $appraisal_template_field_ids = $this->appraisal->fields->map(fn (EmployeeAppraisalField $field) => $field->appraisal_field_id)->toArray();
        $this->fields = [];

        foreach ($this->appraisal->fields as $field) {
            $this->fields[$field->appraisal_field_id] = [
                'id' => $field->id,
                'value' => match ($field->templateField->type) {
                    AppraisalFieldType::NUMBER->value => $field->numeric_value,
                    AppraisalFieldType::TEXT->value, AppraisalFieldType::TEXTAREA->value => $field->text_value,
                    AppraisalFieldType::TEXTAREA->value => $field->text_value,
                    AppraisalFieldType::RICHTEXT->value => $field->text_value,
                    AppraisalFieldType::FILE->value => $field->file_path_value,
                    default => null
                },
                'type' => $field->templateField->type,
            ];
        }

        if ($this->selected_template) {
            // If there are fields in the loaded template not yet added to EmployeeAppraisalFields, consider them as new ones
            foreach ($this->selected_template->sections as $section) {
                foreach ($section->subSections as $sub_section) {
                    foreach ($sub_section->appraisalFields as $appraisal_template_field) {
                        if (! in_array($appraisal_template_field->id, $appraisal_template_field_ids)) {
                            $this->fields[$appraisal_template_field->id] = [
                                'id' => null,
                                'value' => null,
                                'type' => $appraisal_template_field->type,
                            ];
                        }
                    }
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.knowledgebase.edit-staff-evaluation');
    }

    public function updated($property)
    {
        if ($property === 'appraisal_template_id' && $this->appraisal_template_id && $this->appraisal_template_id > 0) {
            $this->fields = [];

            if ($this->appraisal && $this->appraisal_template_id == $this->appraisal->appraisal_template_id) {
                $this->selected_template = $this->appraisal->template;
                $this->populate_fields_from_appraisal();

                return;
            }

            $this->selected_template = AppraisalTemplate::query()
                ->with('sections.subSections.appraisalFields')
                ->find($this->appraisal_template_id);

            foreach ($this->selected_template->sections as $section) {
                foreach ($section->subSections as $sub_section) {
                    foreach ($sub_section->appraisalFields as $appraisal_template_field) {
                        $this->fields[$appraisal_template_field->id] = [
                            'id' => null,
                            'value' => null,
                            'type' => $appraisal_template_field->type,
                        ];
                    }
                }
            }
        }
    }

    public function submit()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $this->appraisal->subject = $this->selected_template->subject;
            $this->appraisal->desired_deadline = $this->selected_template->desired_deadline;
            $this->appraisal->description = $this->selected_template->description;
            $this->appraisal->appraisal_template_id = $this->appraisal_template_id;
            $this->appraisal->employee_id = auth()->user()->employee->id;
            $this->appraisal->deactivated_at = $this->deactivated_at
                ? $this->appraisal->deactivated_at ?? now()
                : null;
            $this->appraisal->save();

            $added_fields = [];
            foreach ($this->selected_template->sections as $section) {
                foreach ($section->subSections as $sub_section) {
                    foreach ($sub_section->appraisalFields as $templateField) {
                        $field = $this->fields[$templateField->id];
                        $appraisal_field = ($field['id'] ?? null)
                            ? EmployeeAppraisalField::query()->findOrFail($field['id'])
                            : new EmployeeAppraisalField;
                        $appraisal_field->appraisal_id = $this->appraisal->id;
                        $appraisal_field->appraisal_field_id = $templateField->id;

                        switch ($field['type']) {
                            case AppraisalFieldType::NUMBER->value:
                                $appraisal_field->numeric_value = $field['value'];
                                break;
                            case AppraisalFieldType::TEXT->value:
                                $appraisal_field->text_value = $field['value'];
                                break;
                            case AppraisalFieldType::TEXTAREA->value:
                                $appraisal_field->text_value = $field['value'];
                                break;
                            case AppraisalFieldType::RICHTEXT->value:
                                $appraisal_field->text_value = $field['value'];
                                break;
                            case AppraisalFieldType::FILE->value:
                                $appraisal_field->file_path_value = gettype($field['value']) == 'string'
                                    ? $field['value']
                                    : $field['value']?->store('public/proposals/files');
                                break;
                            default:
                                break;
                        }

                        $appraisal_field->save();

                        $added_fields[] = $appraisal_field->id;
                    }
                }
            }

            EmployeeAppraisalField::query()
                ->where('appraisal_id', $this->appraisal->id)
                ->whereNotIn('id', $added_fields)
                ->delete();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect()->route('appraisals.employee-appraisals.list')->with('message.success', 'Record saved successfully');
    }
}
