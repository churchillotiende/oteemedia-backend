<?php

namespace App\Livewire\Donor;

use App\Models\Donor;
use App\Models\DonorThematicArea;
use App\Models\Shared\ThematicArea;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class EditDonor extends Component
{
    public ?Donor $donor;

    public ?Collection $thematic_areas;

    public ?string $name;

    public ?string $type;

    public ?string $email;

    public ?string $phone_number;

    public ?array $selected_thematic_areas = [];

    public function mount($id)
    {
        $this->thematic_areas = ThematicArea::query()->orderBy('title')->get();

        $this->donor = Donor::query()->findorfail($id);
        $this->name = $this->donor->name;
        $this->selected_thematic_areas = $this->donor
            ->thematicAreas->map(fn (ThematicArea $thematicArea) => $thematicArea->id)->toArray();
        $this->email = $this->donor->email;
        $this->phone_number = $this->donor->phone_number;
        $this->email = $this->donor->email;
    }

    public function render()
    {
        return view('livewire.donor.edit-donor');
    }

    public function submit()
    {
        \DB::transaction(function () {
            $this->donor->name = $this->name;
            $this->donor->email = $this->email;
            $this->donor->phone_number = $this->phone_number;
            $this->donor->save();

            $added_thematic_areas = [];
            foreach ($this->selected_thematic_areas as $item) {
                $added_thematic_areas[] = DonorThematicArea::query()->updateOrCreate([
                    'donor_id' => $this->donor->id,
                    'thematic_area_id' => $item,
                ])->id;
            }

            DonorThematicArea::query()
                ->where('donor_id', $this->donor->id)
                ->whereNotIn('id', $added_thematic_areas)
                ->delete();
        });

        return redirect()->route('donor.list')->with('message.success', ' updated successfully.');
    }
}
