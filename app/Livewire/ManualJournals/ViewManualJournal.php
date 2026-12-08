<?php

namespace App\Livewire\ManualJournals;

use App\Models\ManualJournal;
use Livewire\Component;

class ViewManualJournal extends Component
{
    public ?ManualJournal $manualJournal;

    public function mount($id)
    {
        $this->manualJournal = ManualJournal::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.manual-journals.view-manual-journal');
    }
}
