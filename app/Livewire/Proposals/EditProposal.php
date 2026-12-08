<?php

namespace App\Livewire\Proposals;

use App\Models\Proposals\Proposal;
use App\Models\Proposals\ProposalField;
use App\Models\Proposals\ProposalTemplate;
use App\Models\Proposals\ProposalTemplateFieldType;
use App\Models\Shared\ModelBudget;
use App\Models\Shared\ModelBudgetItem;
use App\Models\Shared\ThematicArea;
use App\Services\Shared\BrowsershotConfigService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

use function Spatie\LaravelPdf\Support\pdf;

class EditProposal extends Component
{
    use WithFileUploads;

    public ?string $title;

    public ?float $budget;

    public ?int $proposal_template_id = -1;

    public ?int $thematic_area_id = -1;

    public ?ProposalTemplate $selected_template;

    public ?Proposal $proposal;

    public ?array $fields;

    public ?bool $deactivated;

    #[Computed]
    public function proposalTemplates(): Collection
    {
        return ProposalTemplate::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->active()
            ->get();
    }

    #[Computed]
    public function thematicAreas(): Collection
    {
        return ThematicArea::query()
            ->select('id', 'title')
            ->orderBy('title')
            ->active()
            ->get();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'proposal_template_id' => 'required|integer|min:1|exists:proposal_templates,id',
            'thematic_area_id' => 'required|integer|min:1|exists:thematic_areas,id',
            'deactivated' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'proposal_template_id.min' => 'Select a proposal template',
            'thematic_area_id.min' => 'Select a thematic area',
        ];
    }

    public function mount(?int $proposal_id = null)
    {
        $this->proposal = $proposal_id
            ? Proposal::with('fields.templateField', 'template.sections.subSections.templateFields', 'modelBudget:id,referenceable_id,referenceable_type')
                ->findOrFail($proposal_id)
            : new Proposal;

        $this->thematic_area_id = $this->proposal->thematic_area_id ? $this->proposal->thematic_area_id : -1;
        $this->proposal_template_id = $this->proposal->proposal_template_id ? $this->proposal->proposal_template_id : -1;
        $this->title = $this->proposal->title;
        $this->selected_template = $this->proposal->template ?? null;
        $this->deactivated = (bool) $this->proposal->deactivated_at;

        $this->populate_fields_from_proposal();

        $this->budget = $this->proposal->budget ?? 0;
    }

    public function populate_fields_from_proposal(): void
    {
        $proposal_template_field_ids = $this->proposal->fields->map(fn (ProposalField $field) => $field->proposal_template_field_id)->toArray();
        $this->fields = [];

        /** @var \App\Models\Proposals\ProposalField $field */
        foreach ($this->proposal->fields as $field) {
            $this->fields[$field->proposal_template_field_id] = [
                'id' => $field->id,
                'value' => match ($field->templateField->type) {
                    ProposalTemplateFieldType::NUMBER->value => $field->numeric_value,
                    ProposalTemplateFieldType::TEXT->value, ProposalTemplateFieldType::TEXTAREA->value => $field->text_value,
                    ProposalTemplateFieldType::TEXTAREA->value => $field->text_value,
                    ProposalTemplateFieldType::RICHTEXT->value => $field->text_value,
                    ProposalTemplateFieldType::FILE->value => $field->file_path_value,
                    default => null
                },
                'type' => $field->templateField->type,
            ];
        }

        if ($this->selected_template) {
            // If there are fields in the loaded template not yet added to ProposalFields, consider them as new ones
            foreach ($this->selected_template->sections as $section) {
                foreach ($section->subSections as $sub_section) {
                    foreach ($sub_section->templateFields as $proposal_template_field) {
                        if (! in_array($proposal_template_field->id, $proposal_template_field_ids)) {
                            $this->fields[$proposal_template_field->id] = [
                                'id' => null,
                                'value' => null,
                                'type' => $proposal_template_field->type,
                            ];
                        }
                    }
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.proposals.edit-proposal');
    }

    public function updated($property)
    {
        if ($property === 'proposal_template_id' && $this->proposal_template_id && $this->proposal_template_id > 0) {
            $this->fields = [];

            if ($this->proposal && $this->proposal_template_id == $this->proposal->proposal_template_id) {
                $this->selected_template = $this->proposal->template;
                $this->populate_fields_from_proposal();

                return;
            }

            $this->selected_template = ProposalTemplate::query()
                ->with('sections.subSections.templateFields')
                ->find($this->proposal_template_id);

            foreach ($this->selected_template->sections as $section) {
                foreach ($section->subSections as $sub_section) {
                    foreach ($sub_section->templateFields as $proposal_template_field) {
                        $this->fields[$proposal_template_field->id] = [
                            'id' => null,
                            'value' => null,
                            'type' => $proposal_template_field->type,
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
            $this->proposal->title = $this->title;
            $this->proposal->proposal_template_id = $this->proposal_template_id;
            $this->proposal->thematic_area_id = $this->thematic_area_id;
            $this->proposal->partner_id = auth()->user()->partner_id;
            $this->proposal->deactivated_at = $this->deactivated
                ? $this->proposal->deactivated_at ?? now()
                : null;
            $this->proposal->save();

            $added_fields = [];
            foreach ($this->selected_template->sections as $section) {
                foreach ($section->subSections as $sub_section) {
                    foreach ($sub_section->templateFields as $templateField) {
                        $field = $this->fields[$templateField->id];
                        $proposal_field = ($field['id'] ?? null)
                            ? ProposalField::query()->findOrFail($field['id'])
                            : new ProposalField;
                        $proposal_field->proposal_id = $this->proposal->id;
                        $proposal_field->proposal_template_field_id = $templateField->id;

                        switch ($field['type']) {
                            case ProposalTemplateFieldType::NUMBER->value:
                                $proposal_field->numeric_value = $field['value'];
                                break;
                            case ProposalTemplateFieldType::TEXT->value:
                                $proposal_field->text_value = $field['value'];
                                break;
                            case ProposalTemplateFieldType::TEXTAREA->value:
                                $proposal_field->text_value = $field['value'];
                                break;
                            case ProposalTemplateFieldType::RICHTEXT->value:
                                $proposal_field->text_value = $field['value'];
                                break;
                            case ProposalTemplateFieldType::FILE->value:
                                $proposal_field->file_path_value = gettype($field['value']) == 'string'
                                    ? $field['value']
                                    : $field['value']?->store('public/proposals/files');
                                break;
                            default:
                                break;
                        }

                        $proposal_field->save();

                        $added_fields[] = $proposal_field->id;
                    }
                }
            }

            ProposalField::query()
                ->where('proposal_id', $this->proposal->id)
                ->whereNotIn('id', $added_fields)
                ->delete();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect()->route('partners.proposals')->with('message.success', 'Record saved successfully');
    }

    public function editBudget()
    {
        $budget = ModelBudget::firstOrCreate([
            'referenceable_id' => $this->proposal->id,
            'referenceable_type' => Proposal::class,
        ]);

        return redirect()->route('model_budgets.edit', [
            'budget' => $budget->id,
            'prev_url' => urlencode(route('partners.proposals.edit', $this->proposal->id)),
        ]);
    }

    public function printBudget(Proposal $proposal)
    {
        $proposal->load('modelBudget.items', 'partner');

        return pdf()
            ->view('pdf.shared.model-budget', [
                'budgetId' => $proposal->modelBudget->id_string,
                'proposal_id' => $proposal->id_string,
                'proposal_title' => $proposal->title,
                'partner_name' => $proposal->partner->name,
                'partner_email' => $proposal->partner->email,
                'partner_node' => $proposal->partner->node,
                'partner_country' => $proposal->partner->country,
                'partner_phone' => $proposal->partner->phone_number,
                'printed_at' => now()->format('d/m/Y'),
                'items' => $proposal->modelBudget->items->map(fn (ModelBudgetItem $item) => [
                    'name' => $item->name,
                    'unit_price' => number_format($item->unit_price, 2),
                    'quantity' => number_format($item->quantity, 2),
                    'tax' => $item->tax_percentage.'%',
                    'tax_method' => ucwords($item->tax_method),
                    'total' => number_format($item->total, 2),
                ]),
                'gross_total' => number_format($proposal->modelBudget->gross_total, 2),
                'tax_total' => number_format($proposal->modelBudget->tax_total, 2),
                'net_total' => number_format($proposal->modelBudget->net_total, 2),
                'notes' => $proposal->modelBudget->notes,
            ])
            ->withBrowsershot((new BrowsershotConfigService)())
            ->format('a4')
            ->name("Budget-{$proposal->modelBudget->id_string}.pdf");
    }
}
