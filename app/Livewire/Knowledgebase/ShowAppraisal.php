<?php

namespace App\Livewire\Knowledgebase;

use App\Mail\SendAppraisal;
use App\Models\Employee;
use App\Models\Knowledgebase\Appraisal;
use App\Models\Knowledgebase\AppraisalField;
use App\Models\Knowledgebase\AppraisalMeeting;
use App\Models\Knowledgebase\AppraisalSection;
use App\Models\Knowledgebase\AppraisalSubSection;
use App\Models\Proposals\ProposalTemplateFieldType;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Mail;

class ShowAppraisal extends Component
{
    public ?string $subject;

    public ?int $manager_id = -1;

    public $description;

    public ?string $desired_deadline;

    public Collection $managers;

    public $meeting_date;

    public $meeting_description;

    public $appraisal;

    public $status;

    public $mail_to_employee = -1;

    public $mail_to_manager = -1;

    public Collection $meetings;

    public $employee_email;

    public $manager_mail;

    public ?array $sections;

    public ?array $field_types;

    public ?string $start_date;

    public ?string $end_date;

    public ?string $summary;

    public $logged_in_employee;

    public $supervisor;

    public $supervisor_name;

    public function rules(): array
    {
        return [
            'subject' => 'required|string',
            'description' => 'nullable|string',
            // 'sections.*.title' => 'required|string',
            'sections.*.description' => 'nullable|string',

            'sections.*.sub_sections' => 'nullable|array',
            'sections.*.sub_sections.*.title' => 'required|string',
            'sections.*.sub_sections.*.description' => 'nullable|string',

            'sections.*.sub_sections.*.fields' => 'nullable|array',
            'sections.*.sub_sections.*.fields.*.title' => 'required|string',
            'sections.*.sub_sections.*.fields.*.type' => 'required|string',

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
        ];
    }

    public function render()
    {
        return view('livewire.knowledgebase.show-appraisal');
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

    public function new_section(): array
    {
        return [
            'id' => null,
            'title' => '',
            'uuid' => strval(\Str::uuid()),
            'sub_sections' => [$this->new_sub_section()],
        ];
    }

    public function mount(int $appraisal_id)
    {
        $this->managers = Employee::query()
            ->orderByDesc('id')
            ->get();
        $this->appraisal =
            Appraisal::findOrFail($appraisal_id);

        $this->subject = $this->appraisal->subject;
        $this->description = $this->appraisal->description;
        $this->desired_deadline = $this->appraisal->desired_deadline;
        $this->status = $this->appraisal->status;

        $this->field_types = ProposalTemplateFieldType::toArray();

        $this->meetings = AppraisalMeeting::query()
            ->where('appraisal_id', $appraisal_id)
            ->get();
        $this->sections = count($this->appraisal->sections) > 0
            ? $this->appraisal->sections->map(fn (AppraisalSection $section) => [
                'id' => $section->id,
                'title' => $section->title,
                'description' => $section->description,
                'uuid' => strval(\Str::uuid()),
                'sub_sections' => $section->subSections->count() > 0
                    ? $section->subSections->map(fn (AppraisalSubSection $subSection) => [
                        'id' => $subSection->id,
                        'title' => $subSection->title,
                        'description' => $subSection->description,
                        'uuid' => strval(\Str::uuid()),
                        'fields' => $subSection->appraisalFields->count() > 0
                            ? $subSection->appraisalFields->map(fn (AppraisalField $field) => [
                                'id' => $field->id,
                                'title' => $field->title,
                                'type' => $field->type,
                                'uuid' => strval(\Str::uuid()),
                            ])->toArray()
                            : [],
                    ])->toArray()
                    : [],
            ])->toArray()
            : [$this->new_section()];

        $this->logged_in_employee = auth()->user()->employee;
        $supervisor_id = $this->logged_in_employee->jobDetail?->supervisor_id;
        if (! empty($supervisor_id)) {
            $this->supervisor = Employee::query()->findOrFail($supervisor_id);
            $this->supervisor_name = $this->supervisor->name;
        }
    }

    public function scheduleMeeting()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $meeting = new AppraisalMeeting;
            $meeting->meeting_date = $this->meeting_date;
            $meeting->meeting_description = $this->meeting_description;
            $meeting->appraisal_id = $this->appraisal->id;
            $meeting->save();

            \DB::commit();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }

        return redirect(route('appraisal.show', $this->appraisal->id))->with('message.success', 'Meeting Scheduled Successfully');
    }

    public function submit()
    {

        $this->validate();

        try {
            \DB::beginTransaction();
            $this->appraisal->subject = $this->subject;

            $this->appraisal->description = $this->description;
            $this->appraisal->desired_deadline = $this->desired_deadline;
            $this->appraisal->employee_id = auth()->user()->id;
            $this->appraisal->save();

            $added_sections = [];
            $added_sub_sections = [];
            $added_fields = [];
            foreach ($this->sections as $section) {
                $appraisalSection = $section['id']
                    ? AppraisalSection::query()->findOrFail($section['id'])
                    : new AppraisalSection;
                $appraisalSection->appraisal_id = $this->appraisal->id;
                $appraisalSection->title = $section['title'];
                $appraisalSection->description = $section['description'] ?? null;
                $appraisalSection->save();
                $added_sections[] = $appraisalSection->id;

                foreach ($section['sub_sections'] as $sub_section) {
                    $appraisalSubSection = $sub_section['id']
                        ? AppraisalSubSection::query()->findOrFail($sub_section['id'])
                        : new AppraisalSubSection;
                    $appraisalSubSection->appraisal_section_id = $appraisalSection->id;
                    $appraisalSubSection->title = $sub_section['title'];
                    $appraisalSubSection->description = $sub_section['description'] ?? null;
                    $appraisalSubSection->save();
                    $added_sub_sections[] = $appraisalSubSection->id;

                    foreach ($sub_section['fields'] as $field) {
                        $appraisalField = $field['id']
                            ? AppraisalField::query()->findOrFail($field['id'])
                            : new AppraisalField;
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
            // AppraisalField::query()
            //     ->whereHas('subSection.section', function (Builder $q) {
            //         $q->where('appraisal_sub_section_id', $this->appraisal->id);
            //     })
            //     ->whereNotIn('id', $added_fields)
            //     ->delete();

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
        } catch (\Exception $e) {
            \DB::rollBack();
        }

        return redirect()->route('knowledgebase.staff-evaluations.index')->with('message.success', 'Record saved successfully');
    }

    public function markAsDone()
    {
        try {
            \DB::beginTransaction();
            $this->appraisal->status = 'Appraisal Done';
            $this->appraisal->save();

            \DB::commit();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }

        return redirect(route('knowledgebase.staff-evaluations.index'))->with('message.success', 'Appraisal Updated Successfully');
    }

    public function sendMails()
    {
        $employee = User::query()
            ->where('id', $this->appraisal->employee_id)
            ->first();
        $this->employee_email = $employee->email;

        Mail::to($this->employee_email)->send(new SendAppraisal($this->appraisal));
        Mail::to($this->appraisal->manager->email)->send(new SendAppraisal($this->appraisal));

        return redirect()->route('appraisal.show', $this->appraisal->id)
            ->with('message.success', 'Sending emails in the background.');
    }

    public function addSection(): void
    {
        $this->sections[] = $this->new_section();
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
}
