<?php

namespace App\Livewire\Donor;

use App\Models\Donor;
use App\Models\DonorThematicArea;
use App\Models\Shared\ThematicArea;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateDonor extends Component
{
    public ?Collection $thematic_areas;

    public ?string $name;

    public ?string $type;

    public ?string $email;

    public ?string $phone_number;

    public ?array $selected_thematic_areas = [];

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email',
        'phone_number' => 'required',
        'thematic_areas' => 'required',
    ];

    protected $messages = [
        'name.required' => 'This field cannot be empty.',
        'email.required' => 'This field cannot be empty.',
        'phone_number.required' => 'This field cannot be empty.',
        'thematic_areas.required' => 'This field cannot be empty.',
    ];

    public function mount()
    {
        $this->thematic_areas = ThematicArea::orderBy('title')->get();
    }

    public function render()
    {
        return view('livewire.donor.create-donor');
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $donor = Donor::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone_number' => $this->phone_number,
            ]);

            foreach ($this->selected_thematic_areas as $item) {
                DonorThematicArea::create([
                    'donor_id' => $donor->id,
                    'thematic_area_id' => $item,
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            throw $th;
        }

        session()->flash('message.success', ' Donor created successfully!');

        return redirect()->route('donor.list');
    }
}
