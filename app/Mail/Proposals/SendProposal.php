<?php

namespace App\Mail\Proposals;

use App\Models\Proposals\Proposal;
use App\Models\Proposals\ProposalTemplateField;
use App\Models\Proposals\ProposalTemplateFieldType;
use App\Models\Proposals\ProposalTemplateSection;
use App\Models\Proposals\ProposalTemplateSubSection;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendProposal extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public ?array $attachment_paths;

    public ?array $fields;

    public ?object $proposal;

    /**
     * Create a new message instance.
     */
    public function __construct(Proposal $proposal)
    {
        $proposal->load('template.sections.subSections.templateFields');
        $this->attachment_paths = [];
        foreach ($proposal->fields as $field) {
            if ($field->templateField->type == ProposalTemplateFieldType::FILE->value) {
                $this->attachment_paths[] = $field->file_path_value;
            } else {
                $this->fields[$field->proposal_template_field_id] = [
                    'id' => $field->id,
                    'value' => match ($field->templateField->type) {
                        ProposalTemplateFieldType::NUMBER->value => $field->numeric_value,
                        ProposalTemplateFieldType::TEXT->value => $field->text_value,
                        ProposalTemplateFieldType::TEXTAREA->value => $field->text_value,
                        default => null
                    },
                    'type' => $field->templateField->type,
                ];
            }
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
                            ->templateFields->map(function (ProposalTemplateField $templateField) {
                                return (object) [
                                    'id' => $templateField->id,
                                    'title' => $templateField->title,
                                    'type' => $templateField->type,
                                    'field_id' => $this->fields[$templateField->id]['id'] ?? '',
                                    'field_value' => $this->fields[$templateField->id]['value'] ?? '',
                                    'field_type' => $this->fields[$templateField->id]['type'] ?? '',
                                ];
                            }),
                    ]),
                ]),
        ];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Proposal: {$this->proposal->title}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.proposals.send-proposal',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return $this->attachment_paths;
    }
}
