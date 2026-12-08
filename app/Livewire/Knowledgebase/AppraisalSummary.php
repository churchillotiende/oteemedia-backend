<?php

namespace App\Livewire\Knowledgebase;

use App\Mail\SendAppraisalSummary;
use App\Models\Employee;
use App\Models\Knowledgebase\Appraisal;
use App\Models\Knowledgebase\AppraisalComment;
use App\Models\Knowledgebase\AppraisalField;
use App\Models\Knowledgebase\Appraisals\AppraisalFieldType;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use App\Models\Knowledgebase\Appraisals\EmployeeAppraisalField;
use App\Models\Knowledgebase\AppraisalSection;
use App\Models\Knowledgebase\AppraisalSubSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Mail;

class AppraisalSummary extends Component
{
    public ?int $appraisal_template_id = -1;

    public ?AppraisalTemplate $selected_template;

    public ?Appraisal $appraisal;

    public $fields;

    public ?bool $deactivated_at;

    public $logged_in_employee;

    public ?string $subject;

    public ?int $manager_id = -1;

    public ?string $description;

    public ?string $desired_deadline;

    public Collection $managers;

    public ?array $sections;

    public ?array $field_types;

    public ?string $start_date;

    public ?string $end_date;

    public ?array $emails;

    public $users_data = [];

    public $selectAll = false;

    public $selectedEmployees = [];

    public $employeeEditingEnabled = false;

    public $managerEditingEnabled = false;

    public ?string $comment;

    public ?AppraisalComment $appraisal_comment;

    #[Computed]
    public function appraisalTemplates(): Collection
    {
        return AppraisalTemplate::query()->select('id', 'subject')->orderBy('subject')->get();
    }

    public function render()
    {
        return view('livewire.knowledgebase.appraisal-summary');
    }

    public function rules(): array
    {
        return [
            'manager_id' => 'required|int',
            'subject' => 'required|string',
            'description' => 'text|nullable',
            'desired_deadline' => 'date|nullable',
            'sections' => 'required|array',
            'sections.*.title' => 'required|string',
            'sections.*.description' => 'nullable|string',

            'sections.*.sub_sections' => 'nullable|array',
            'sections.*.sub_sections.*.title' => 'required|string',
            'sections.*.sub_sections.*.description' => 'nullable|string',

            'sections.*.sub_sections.*.fields' => 'nullable|array',
            'sections.*.sub_sections.*.fields.*.title' => 'required|string',
            'sections.*.sub_sections.*.fields.*.type' => ['required', 'string', Rule::enum(AppraisalFieldType::class)],
            'appraisal_template_id' => 'required|integer|min:1|exists:appraisal_templates,id',
            'deactivated_at' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'sections.*.title.required' => 'This section title is required',
            'sections.*.fields.required' => 'This section needs atleast one field',
            'sections.*.fields.*.title.required' => 'The field title is required',
            'sections.*.fields.*.type.required' => 'The field type is required',
            'sections.*.fields.*.type.*' => 'The selected field is invalid',
            'appraisal_template_id.min' => 'Select an appraisal template',
        ];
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
                    default => null,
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

    public function mount(?int $appraisal_id = null): void
    {
        $this->appraisal = $appraisal_id ? Appraisal::findOrFail($appraisal_id) : new Appraisal;

        $this->appraisal_template_id = $this->appraisal->appraisal_template_id ? $this->appraisal->appraisal_template_id : -1;
        $this->subject = $this->appraisal->subject;

        $this->selected_template = $this->appraisal->template ?? null;
        $this->deactivated_at = (bool) $this->appraisal->deactivated_at;
        $this->desired_deadline = $this->appraisal->desired_deadline ?? '';
        $this->description = $this->appraisal->description ?? '';

        $this->populate_fields_from_appraisal();

        $this->field_types = AppraisalFieldType::toArray();
        // dd($this->template->sections);

        // Group fields by section and subsection titles

        $this->sections =
            count($this->appraisal->sections) > 0
                ? $this->appraisal->sections
                    ->map(
                        fn (AppraisalSection $section) => [
                            'id' => $section->id,
                            'title' => $section->title,
                            'description' => $section->description,
                            'uuid' => strval(\Str::uuid()),
                            'sub_sections' => $section->subSections->count() > 0
                                    ? $section->subSections
                                        ->map(
                                            fn (AppraisalSubSection $subSection) => [
                                                'id' => $subSection->id,
                                                'title' => $subSection->title,
                                                'description' => $subSection->description,
                                                'uuid' => strval(\Str::uuid()),
                                                'fields' => $subSection->appraisalFields->count() > 0
                                                        ? $subSection->appraisalFields
                                                            ->map(
                                                                fn (AppraisalField $field) => [
                                                                    'id' => $field->id,
                                                                    'title' => $field->title,
                                                                    'type' => $field->type,
                                                                    'uuid' => strval(\Str::uuid()),
                                                                ],
                                                            )
                                                            ->toArray()
                                                        : [],
                                            ],
                                        )
                                        ->toArray()
                                    : [],
                        ],
                    )
                    ->toArray()
                : [$this->new_section()];

        $this->appraisal_comment = new AppraisalComment;

    }

    public function submit_comment()
    {
        $this->validate([
            'comment' => 'required|string',
        ]);

        try {
            \DB::beginTransaction();

            $employee = Employee::query()
                ->where('id', auth()->user()->employee->id)
                ->first();

            $this->appraisal_comment->comment = $this->comment;
            $this->appraisal_comment->employee_id = $employee->id;
            $this->appraisal_comment->supervisor_id = $this->appraisal->supervisor_id;
            $this->appraisal_comment->appraisal_id = $this->appraisal->id;

            $this->appraisal_comment->save();

            \DB::commit();
        } catch (\Exception $e) {
            session()->flash('message.error', $e->getMessage());
        }

        return redirect()
            ->route('knowledgebase.summary.edit', $this->appraisal->id)
            ->with('message.success', 'Comment submitted successfully');
    }

    public function new_section(): array
    {
        return [
            'id' => null,
            'title' => '',
            'uuid' => strval(\Str::uuid()),
            'sub_sections' => [$this->new_sub_section()],
        ];
    }

    public function addSection(): void
    {
        $this->sections[] = $this->new_section();
    }

    public function new_field(): array
    {
        return ['id' => null, 'title' => '', 'type' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function new_sub_section(): array
    {
        return [
            'id' => null,
            'title' => '',
            'uuid' => strval(\Str::uuid()),
            'fields' => [$this->new_field()],
        ];
    }

    public function removeSection(int $section_idx): void
    {
        array_splice($this->sections, $section_idx, 1);
    }

    public function addSubSection(int $section_idx): void
    {
        $this->sections[$section_idx]['sub_sections'][] = $this->new_sub_section();
    }

    public function removeSubSection(int $section_idx, int $sub_section_idx): void
    {
        array_splice($this->sections[$section_idx]['sub_sections'], $sub_section_idx, 1);
    }

    public function addField(int $section_idx, int $sub_section_idx): void
    {
        $this->sections[$section_idx]['sub_sections'][$sub_section_idx]['fields'][] = $this->new_field();
    }

    public function removeField(int $section_idx, int $sub_section_idx, int $id): void
    {
        array_splice($this->sections[$section_idx]['sub_sections'][$sub_section_idx]['fields'], $id, 1);
    }

    public function sendEmails()
    {
        $employee = Employee::query()

            ->where('id', $this->appraisal->employee_id)
            ->first();

        $supervisor = Employee::query()

            ->where('id', $this->appraisal->supervisor_id)
            ->first();

        $employee_email = $employee->email;
        $supervisor_email = $supervisor->email;

        Mail::to($employee_email)->send(new SendAppraisalSummary($this->appraisal)); //Send Email to Employee
        Mail::to($supervisor_email)->send(new SendAppraisalSummary($this->appraisal)); // send email to supervisor

        return redirect()->route('appraisals.summaries.list')->with('message.success', 'Sending emails in the background.');
    }

    public function submit()
    {
        $this->appraisal->subject = $this->subject;

        $this->appraisal->description = $this->description;
        $this->appraisal->desired_deadline = $this->desired_deadline;
        // $this->appraisal->manager_id = $this->manager_id;
        $this->appraisal->employee_id = auth()->user()->employee->id;
        $this->appraisal->save();

        $added_sections = [];
        $added_sub_sections = [];
        $added_fields = [];
        foreach ($this->appraisal->sections as $section) {
            foreach ($section->subSections as $sub_section) {
                foreach ($sub_section->appraisalFields as $templateField) {
                    $field = $this->fields[$templateField->id];
                    $appraisal_field = $field['id'] ?? null ? EmployeeAppraisalField::query()->findOrFail($field['id']) : new EmployeeAppraisalField;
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
                            $appraisal_field->file_path_value = gettype($field['value']) == 'string' ? $field['value'] : $field['value']?->store('public/proposals/files');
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
        foreach ($this->sections as $section) {
            $appraisalSection = $section['id'] ? AppraisalSection::query()->findOrFail($section['id']) : new AppraisalSection;
            $appraisalSection->appraisal_id = $this->appraisal->id;
            $appraisalSection->title = $section['title'];
            $appraisalSection->description = $section['description'] ?? null;
            $appraisalSection->save();
            $added_sections[] = $appraisalSection->id;

            foreach ($section['sub_sections'] as $sub_section) {
                $appraisalSubSection = $sub_section['id'] ? AppraisalSubSection::query()->findOrFail($sub_section['id']) : new AppraisalSubSection;
                $appraisalSubSection->appraisal_section_id = $appraisalSection->id;
                $appraisalSubSection->title = $sub_section['title'];
                $appraisalSubSection->description = $sub_section['description'] ?? null;
                $appraisalSubSection->save();
                $added_sub_sections[] = $appraisalSubSection->id;

                foreach ($sub_section['fields'] as $field) {
                    $appraisalField = $field['id'] ? AppraisalField::query()->findOrFail($field['id']) : new AppraisalField;
                    $appraisalField->appraisal_sub_section_id = $appraisalSubSection->id;
                    $appraisalField->title = $field['title'];
                    $appraisalField->type = $field['type'];
                    $appraisalField->save();

                    $added_fields[] = $appraisalField->id;
                }
            }
        }

        // ==============================================================
        // INFO: Constrain to only the $template_id to prevent data loss
        // Delete records not inserted/updated in this function
        // ==============================================================
        AppraisalField::query()
            ->whereHas('subSection.section', function (Builder $q) {
                $q->where('appraisal_sub_section_id', $this->appraisal->id);
            })
            ->whereNotIn('id', $added_fields)
            ->delete();

        AppraisalSubSection::query()
            ->whereHas('section', function (Builder $q) {
                $q->where('appraisal_section_id', $this->appraisal->id);
            })
            ->whereNotIn('id', $added_sub_sections)
            ->delete();

        AppraisalSection::query()
            ->where('appraisal_id', $this->appraisal->id)
            ->whereNotIn('id', $added_sections)
            ->delete();
        \DB::commit();
        // } catch (\Exception $e) {
        //     \DB::rollBack();
        // }

        return redirect()->route('appraisals.summaries.list')->with('message.success', 'Record saved successfully');
    }
}
