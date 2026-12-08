<?php

namespace App\Livewire\Knowledgebase\Appraisals;

use App\Mail\SendAppraisal;
use App\Models\Employee;
use App\Models\Knowledgebase\AppraisalField;
use App\Models\Knowledgebase\Appraisals\AppraisalFieldType;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplateSection;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplateSubSection;
use App\Models\User;
use App\Notifications\AppraisalCompleted;
use App\Notifications\AppraisalTemplateCreated;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Mail;
use Notification;

class EditAppraisalTemplate extends Component
{
    public ?AppraisalTemplate $template;

    public ?string $subject;

    public ?int $supervisor_id;

    public ?string $description = '';

    public ?string $desired_deadline;

    public ?string $manager;

    public $appraisal;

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

    public $logged_in_employee;

    public function toggleEmployeeEditing()
    {
        $this->employeeEditingEnabled = ! $this->employeeEditingEnabled;
    }

    public function toggleManagerEditing()
    {
        $this->managerEditingEnabled = ! $this->managerEditingEnabled;
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string',
            'description' => 'nullable|string',
            'desired_deadline' => 'nullable|date',
            'sections' => 'required|array',
            'sections.*.title' => 'required|string',
            'sections.*.description' => 'nullable|string',

            'sections.*.sub_sections' => 'nullable|array',
            'sections.*.sub_sections.*.title' => 'required|string',
            'sections.*.sub_sections.*.description' => 'nullable|string',

            'sections.*.sub_sections.*.fields' => 'nullable|array',
            'sections.*.sub_sections.*.fields.*.title' => 'required|string',
            'sections.*.sub_sections.*.fields.*.type' => ['required', 'string', Rule::enum(AppraisalFieldType::class)],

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

    public function toggleSelectAll()
    {
        $this->selectedEmployees = $this->selectAll
            ? array_fill_keys($this->getEmployeeIds(), true)
            : [];
    }

    private function getEmployeeIds()
    {
        $users = Employee::query()
            ->get();

        return collect($users)->pluck('id')->toArray();
    }

    public function toggleSelectedEmployees()
    {
        $this->selectAll = false;
    }

    public function mount(?int $template_id = null): void
    {
        $this->users_data = Employee::query()
            ->orderByDesc('id')
            ->whereNull('deactivated_at')
            // ->when(
            //     ! empty($this->search),
            //     fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%")
            // )
            ->get();

        $selectedEmployeeIds = DB::table('appraisal_template_employee')
            ->where('appraisal_template_id', $template_id)
            ->pluck('employee_id')
            ->toArray();

        // Set the selectedEmployees array based on the fetched employee ids
        foreach ($selectedEmployeeIds as $employeeId) {
            $this->selectedEmployees[$employeeId] = true;
        }

        $this->manager = Employee::query()
            ->orderByDesc('id')
            ->get();
        $this->appraisal = $template_id
            ? AppraisalTemplate::findOrFail($template_id)
            : new AppraisalTemplate;

        $this->subject = $this->appraisal->subject;
        $this->description = $this->appraisal->description ?? '';
        $this->desired_deadline = $this->appraisal->desired_deadline;

        $this->field_types = AppraisalFieldType::toArray();
        // dd($this->template->sections);

        $this->sections = count($this->appraisal->sections) > 0
            ? $this->appraisal->sections->map(fn (AppraisalTemplateSection $section) => [
                'id' => $section->id,
                'title' => $section->title,
                'description' => $section->description,
                'uuid' => strval(\Str::uuid()),
                'sub_sections' => $section->subSections->count() > 0
                    ? $section->subSections->map(fn (AppraisalTemplateSubSection $subSection) => [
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
    }

    public function submit()
    {

        $this->validate();

        // try {
        //     \DB::beginTransaction();
        $selectedEmployeeIds = array_keys(array_filter($this->selectedEmployees));
        $supervisorIds = Employee::query()
            ->whereIn('id', $selectedEmployeeIds)
            ->whereNull('deactivated_at')
            ->pluck('id');

        // Retrieve all employees with the selected IDs from the database
        $employees = Employee::query()
            ->whereIn('id', $selectedEmployeeIds)
            ->whereNull('deactivated_at')
            ->get();
        $this->appraisal->subject = $this->subject;

        $this->appraisal->description = $this->description;
        $this->appraisal->desired_deadline = $this->desired_deadline;
        // $this->appraisal->manager_id = $this->manager_id;
        $this->appraisal->employee_id = auth()->user()->id;
        $this->appraisal->save();
        $this->appraisal->supervisors()->sync($supervisorIds);

        $this->appraisal->employees()->sync($selectedEmployeeIds);

        $added_sections = [];
        $added_sub_sections = [];
        $added_fields = [];
        foreach ($this->sections as $section) {
            $appraisalSection = $section['id']
                ? AppraisalTemplateSection::query()->findOrFail($section['id'])
                : new AppraisalTemplateSection;
            $appraisalSection->appraisal_template_id = $this->appraisal->id;
            $appraisalSection->title = $section['title'];
            $appraisalSection->description = $section['description'] ?? null;
            $appraisalSection->save();
            $added_sections[] = $appraisalSection->id;

            foreach ($section['sub_sections'] as $sub_section) {
                $appraisalSubSection = $sub_section['id']
                    ? AppraisalTemplateSubSection::query()->findOrFail($sub_section['id'])
                    : new AppraisalTemplateSubSection;
                $appraisalSubSection->appraisal_template_section_id = $appraisalSection->id;
                $appraisalSubSection->title = $sub_section['title'];
                $appraisalSubSection->description = $sub_section['description'] ?? null;
                $appraisalSubSection->save();
                $added_sub_sections[] = $appraisalSubSection->id;

                foreach ($sub_section['fields'] as $field) {
                    $appraisalField = $field['id']
                        ? AppraisalField::query()->findOrFail($field['id'])
                        : new AppraisalField;

                    $appraisalField->appraisal_template_sub_section_id = $appraisalSubSection->id;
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

        AppraisalTemplateSubSection::query()
            ->whereHas('section', function (Builder $q) {
                $q->where('appraisal_template_section_id', $this->appraisal->id);
            })
            ->whereNotIn('id', $added_sub_sections)
            ->delete();

        AppraisalTemplateSection::query()
            ->where('appraisal_template_id', $this->appraisal->id)
            ->whereNotIn('id', $added_sections)
            ->delete();
        \DB::commit();
        // } catch (\Exception $e) {
        //     \DB::rollBack();
        // }

        $this->sendEmails();

        return redirect()->route('knowledgebase.staff-evaluations.index')->with('message.success', 'Record saved successfully');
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

    public function addEmail(): void
    {
        $this->emails[] = '';
    }

    public function removeEmails(int $idx): void
    {
        array_splice($this->emails, $idx, 1);
    }

    public function sendEmails()
    {

        $selectedEmployeeIds = array_keys(array_filter($this->selectedEmployees));

        // Get the first five employee IDs
        $firstFiveEmployeeIds = array_slice($selectedEmployeeIds, 0, 5);

        // Retrieve employees from the database with the first five IDs
        $employees = Employee::whereIn('id', $selectedEmployeeIds)->get();

        // $employees = Employee::whereIn('employee_id', $selectedEmployeeIds)->get();

        // Send email to each selected employee
        foreach ($employees as $employee) {
            Mail::to($employee->email)->send(new SendAppraisal($this->appraisal));
            Notification::send($employee, new AppraisalTemplateCreated($this->appraisal));
        }
        // $employee = User::query()

        //     ->where('id', $this->appraisal->employee_id)
        //     ->first();

        // $employee_email = $employee->email;

        // foreach ($this->emails as $email) {
        //     Mail::to($email)->send(new SendAppraisal($this->appraisal));
        // }

        User::findOrFail(auth()->user()->id)->notify(new AppraisalCompleted);

        return redirect()->route('knowledgebase.staff-evaluations.index')
            ->with('message.success', 'Sending emails in the background.');
    }

    public function render()
    {
        return view('livewire.knowledgebase.appraisals.edit-appraisal-template');
    }
}
