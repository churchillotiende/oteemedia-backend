<?php

namespace App\Livewire\Proposals;

use App\Mail\Proposals\SendProposal;
use App\Models\Proposals\Proposal;
use App\Models\Proposals\ProposalTemplateField;
use App\Models\Proposals\ProposalTemplateFieldType;
use App\Models\Proposals\ProposalTemplateSection;
use App\Models\Proposals\ProposalTemplateSubSection;
use App\Models\Shared\Discussion;
use Illuminate\Support\Collection;
use Livewire\Component;
use Mail;
use Spatie\Activitylog\Models\Activity;

class ShowProposal extends Component
{
    public ?object $proposal;

    public ?array $fields;

    public ?Collection $activity_logs;

    public ?array $emails;

    public function mount(int $proposal_id)
    {
        $proposal = Proposal::query()
            ->with('thematicArea', 'template.sections.subSections.templateFields')
            ->findOrFail($proposal_id);

        $this->activity_logs = Activity::query()
            ->where('subject_type', Proposal::class)
            ->with('causer:id,first_name,surname')
            ->orderByDesc('id')
            ->select('id', 'description', 'causer_id', 'causer_type', 'created_at')
            ->get()
            ->map(fn (Activity $activity) => (object) [
                'id' => $activity->id,
                'initials' => strtoupper(($activity->causer->first_name[0] ?? '').($activity->causer->surname[0] ?? '')),
                'description' => $activity->description,
                'created_at' => $activity->created_at->diffForHumans(),
            ]);

        foreach ($proposal->fields as $field) {
            $this->fields[$field->proposal_template_field_id] = [
                'id' => $field->id,
                'value' => match ($field->templateField->type) {
                    ProposalTemplateFieldType::NUMBER->value => $field->numeric_value,
                    ProposalTemplateFieldType::TEXT->value => $field->text_value,
                    ProposalTemplateFieldType::TEXTAREA->value => $field->text_value,
                    ProposalTemplateFieldType::FILE->value => $field->file_path_value,
                    default => null
                },
                'type' => $field->templateField->type,
            ];
        }

        $this->proposal = (object) [
            'id' => $proposal->id,
            'title' => $proposal->title,
            'thematic_area' => $proposal->thematicArea->title,
            'template_name' => $proposal->template->name,
            'budget' => $proposal->budget,
            'template_sections' => $proposal->template
                ->sections->map(fn (ProposalTemplateSection $section, int $sectionIdx) => (object) [
                    'idx' => $sectionIdx += 1,
                    'title' => "{$sectionIdx}. {$section->title}",
                    'description' => $section->description,
                    'sub_sections' => $section->subSections->map(fn (ProposalTemplateSubSection $subSection, int $subSectionIdx) => (object) [
                        'idx' => $subSectionIdx += 1,
                        'title' => "{$sectionIdx}.{$subSectionIdx} {$subSection->title}",
                        'description' => $subSection->description,
                        'template_fields' => $subSection
                            ->templateFields->map(fn (ProposalTemplateField $templateField) => (object) [
                                'id' => $templateField->id,
                                'title' => $templateField->title,
                                'type' => $templateField->type,
                            ]),
                    ]),
                ]),
        ];

        $this->emails = [''];
    }

    public function render()
    {
        return view('livewire.proposals.show-proposal');
    }

    public function sendEmails()
    {
        $this->validate([
            'emails' => 'required|array|min:1',
            'emails.*' => 'required|string|email',
        ], [
            'emails.*.required' => 'This field is required',
            'emails.*.email' => 'Email Address #:position is invalid',
        ]);

        $proposal = Proposal::query()
            ->with('thematicArea', 'template.sections.subSections.templateFields')
            ->findOrFail($this->proposal->id);

        foreach ($this->emails as $email) {
            Mail::to($email)->send(new SendProposal($proposal));
        }

        return redirect()->route('proposals.show', $this->proposal->id)
            ->with('message.success', 'Sending emails in the background.');
    }

    public function addEmail(): void
    {
        $this->emails[] = '';
    }

    public function removeEmails(int $idx): void
    {
        array_splice($this->emails, $idx, 1);
    }

    public function discuss()
    {
        $discussion = Discussion::firstOrCreate([
            'referenceable_id' => $this->proposal->id,
            'referenceable_type' => Proposal::class,
        ]);

        return redirect()->route('discussions', $discussion->id);
    }
}
