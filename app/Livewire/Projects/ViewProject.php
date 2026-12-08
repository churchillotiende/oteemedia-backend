<?php

namespace App\Livewire\Projects;

use App\Models\Project;
use Livewire\Component;

class ViewProject extends Component
{
    public $project;

    public function mount($id)
    {
        $this->project = Project::with('donors', 'partners', 'thematicAreas', 'employees')->findOrFail($id);
        // dd($this->project);
    }

    public function render()
    {

        return view('livewire.projects.view-project');
    }
}
