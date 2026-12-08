<?php

namespace App\Livewire\Grants;

use App\Models\Donor;
use App\Models\Grant;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateGrant extends Component
{
    public $donors = [];

    public $projects = [];

    public $donor_id;

    public $project_id;

    public $date;

    public $notes;

    public $amount;

    public $reference_number;

    public function mount()
    {
        $this->donors = Donor::all();
        $this->projects = Project::all();
    }

    public function submit()
    {
        $data = $this->validate([
            'donor_id' => 'required|integer',
            'project_id' => 'nullable|integer',
            'date' => 'nullable|date',
            'notes' => 'nullable|string',
            'amount' => 'required|numeric',
        ]);
        // try {

        $count = Grant::withTrashed()->count();
        $rno = $count + 1;
        $this->reference_number = 'GNO'.$rno;
        // DB::beginTransaction();
        $count = Grant::count();
        $data['reference_number'] = $this->reference_number;
        $grant = Grant::create($data);

        //     DB::commit();
        // } catch (\Throwable $th) {
        //     DB::rollBack();
        // }
        return redirect()->route('grants.index')->with('message.success', 'Grant received successfully!');
    }

    public function render()
    {
        return view('livewire.grants.create-grant');
    }
}
