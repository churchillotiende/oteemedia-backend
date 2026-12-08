<?php

namespace App\Livewire\Projects;

use App\Models\Employee;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Shared\Discussion;
use Livewire\Component;

class Chat extends Component
{
    public $projects;

    public $project;

    public function mount()
    {
        // employee or partner
        $employee = auth()->user()->employee;
        $partner = Partner::where('user_id', auth()->user()->id)->first();
        if ($employee || $partner) {
            $this->projects = Project::with('donors', 'partners', 'thematicAreas')->orderBy('name')->get();
        }
    }

    public function discuss($id)
    {

        $this->project = Project::findorfail($id);

        $discussion = Discussion::firstOrCreate([
            'referenceable_id' => $this->project->id,
            'referenceable_type' => Project::class,
        ]);

        return redirect()->route('discussions', $discussion->id);
    }

    public function render()
    {
        return view('livewire.projects.chat');
    }
}
