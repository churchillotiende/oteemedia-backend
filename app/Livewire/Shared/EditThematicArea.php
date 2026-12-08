<?php

namespace App\Livewire\Shared;

use App\Models\Shared\ThematicArea;
use Illuminate\Validation\Rule;
use Livewire\Component;

class EditThematicArea extends Component
{
    public ?ThematicArea $thematicArea;

    public ?string $title;

    public ?string $description;

    public ?bool $deactivated;

    public function rules(): array
    {

        return [
            'title' => [
                'required', 'string', $this->thematicArea?->id
                    ? Rule::unique('thematic_areas', 'title')->ignore($this->thematicArea->id)
                    : Rule::unique('thematic_areas', 'title'),
            ],
            'description' => 'nullable|string',
            'deactivated' => 'nullable|boolean',
        ];
    }

    public function mount(?int $thematic_area_id = null): void
    {
        $this->thematicArea = $thematic_area_id
            ? ThematicArea::findOrFail($thematic_area_id)
            : new ThematicArea;

        $this->title = $this->thematicArea->title;
        $this->description = $this->thematicArea->description;
        $this->deactivated = (bool) $this->thematicArea->deactivated_at;
    }

    public function render()
    {
        return view('livewire.shared.edit-thematic-area');
    }

    public function submit()
    {
        $this->validate();

        $this->thematicArea->title = $this->title;
        $this->thematicArea->description = $this->description;
        $this->thematicArea->deactivated_at = $this->deactivated
            ? $this->thematicArea->deactivated_at ?? now()
            : null;

        $this->thematicArea->save();

        return redirect()->route('thematic-areas')->with('message.success', 'Record saved successfully');
    }
}
