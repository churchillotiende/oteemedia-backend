<?php

namespace App\Livewire\Travel;

use App\Models\Travel;
use Livewire\Component;

class ShowTravel extends Component
{
    public $travel;

    public function mount($id)
    {
        $this->travel = Travel::where('id', $id)->with('project')->first();
        // dd($this->travel);
    }

    public function render()
    {
        return view('livewire.travel.show-travel');
    }
}
