<?php

namespace App\Livewire\Proposals;

use App\Models\Proposals\ProposalTemplate;
use App\Models\Proposals\ProposalTemplateField;
use App\Models\Proposals\ProposalTemplateFieldType;
use App\Models\Proposals\ProposalTemplateSection;
use App\Models\Proposals\ProposalTemplateSubSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Component;

class EditProposalTemplate extends Component
{
    public ?ProposalTemplate $template;

    public ?string $name;

    public ?string $gender;

    public ?string $description;

    public ?string $start_date;

    public ?string $end_date;

    public ?float $budget;

    public ?array $sections;

    public ?array $field_types;

    public ?bool $deactivated;

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'deactivated' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'budget' => 'nullable|numeric',

            'sections' => 'required|array',
            'sections.*.title' => 'required|string',
            'sections.*.description' => 'nullable|string',

            'sections.*.sub_sections' => 'nullable|array',
            'sections.*.sub_sections.*.title' => 'required|string',
            'sections.*.sub_sections.*.description' => 'nullable|string',

            'sections.*.sub_sections.*.fields' => 'nullable|array',
            'sections.*.sub_sections.*.fields.*.title' => 'required|string',
            'sections.*.sub_sections.*.fields.*.type' => ['required', 'string', Rule::enum(ProposalTemplateFieldType::class)],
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

    public function mount(?int $template_id = null): void
    {
        $this->template = $template_id
            ? ProposalTemplate::findOrFail($template_id)
            : new ProposalTemplate;

        $this->name = $this->template->name;
        $this->description = $this->template->description;
        $this->start_date = $this->template->start_date?->toDateString();
        $this->end_date = $this->template->end_date?->toDateString();
        $this->budget = $this->template->budget;
        $this->deactivated = (bool) $this->template->deactivated_at;

        $this->field_types = ProposalTemplateFieldType::toArray();
        // dd($this->template->sections);

        $this->sections = count($this->template->sections) > 0
            ? $this->template->sections->map(fn (ProposalTemplateSection $section) => [
                'id' => $section->id,
                'title' => $section->title,
                'description' => $section->description,
                'uuid' => strval(\Str::uuid()),
                'sub_sections' => $section->subSections->count() > 0
                    ? $section->subSections->map(fn (ProposalTemplateSubSection $subSection) => [
                        'id' => $subSection->id,
                        'title' => $subSection->title,
                        'description' => $subSection->description,
                        'uuid' => strval(\Str::uuid()),
                        'fields' => $subSection->templateFields->count() > 0
                            ? $subSection->templateFields->map(fn (ProposalTemplateField $field) => [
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

    public function render()
    {
        return view('livewire.proposals.edit-proposal-template');
    }

    public function submit()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $this->template->name = $this->name;
            $this->template->description = $this->description;
            $this->template->start_date = $this->start_date;
            $this->template->end_date = $this->end_date;
            $this->template->budget = $this->budget;
            $this->template->deactivated_at = $this->deactivated
                ? $this->template->deactivated_at ?? now()
                : null;
            $this->template->save();

            $added_sections = [];
            $added_sub_sections = [];
            $added_fields = [];
            foreach ($this->sections as $section) {
                $templateSection = $section['id']
                    ? ProposalTemplateSection::query()->findOrFail($section['id'])
                    : new ProposalTemplateSection;
                $templateSection->proposal_template_id = $this->template->id;
                $templateSection->title = $section['title'];
                $templateSection->description = $section['description'] ?? null;
                $templateSection->save();
                $added_sections[] = $templateSection->id;

                foreach ($section['sub_sections'] as $sub_section) {
                    $templateSubSection = $sub_section['id']
                        ? ProposalTemplateSubSection::query()->findOrFail($sub_section['id'])
                        : new ProposalTemplateSubSection;
                    $templateSubSection->proposal_template_section_id = $templateSection->id;
                    $templateSubSection->title = $sub_section['title'];
                    $templateSubSection->description = $sub_section['description'] ?? null;
                    $templateSubSection->save();
                    $added_sub_sections[] = $templateSubSection->id;

                    foreach ($sub_section['fields'] as $field) {
                        $templateField = $field['id']
                            ? ProposalTemplateField::query()->findOrFail($field['id'])
                            : new ProposalTemplateField;
                        $templateField->proposal_template_sub_section_id = $templateSubSection->id;
                        $templateField->title = $field['title'];
                        $templateField->type = $field['type'];
                        $templateField->save();

                        $added_fields[] = $templateField->id;
                    }
                }
            }

            // ==============================================================
            // INFO: Constrain to only the $template_id to prevent data loss
            // Delete records not inserted/updated in this function
            // ==============================================================
            ProposalTemplateField::query()
                ->whereHas('subSection.section', function (Builder $q) {
                    $q->where('proposal_template_id', $this->template->id);
                })
                ->whereNotIn('id', $added_fields)
                ->delete();

            ProposalTemplateSubSection::query()
                ->whereHas('section', function (Builder $q) {
                    $q->where('proposal_template_id', $this->template->id);
                })
                ->whereNotIn('id', $added_sub_sections)
                ->delete();

            ProposalTemplateSection::query()
                ->where('proposal_template_id', $this->template->id)
                ->whereNotIn('id', $added_sections)
                ->delete();
            // ##############################################################

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect()->route('proposals.templates')->with('message.success', 'Record saved successfully');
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
