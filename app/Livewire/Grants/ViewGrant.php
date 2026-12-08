<?php

namespace App\Livewire\Grants;

use App\Models\Grant;
use Livewire\Component;

class ViewGrant extends Component
{
    public $grant;

    public function mount($id)
    {
        $this->grant = Grant::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.grants.view-grant');
    }
}
