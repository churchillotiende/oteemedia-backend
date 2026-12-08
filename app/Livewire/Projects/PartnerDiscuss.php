<?php

namespace App\Livewire\Projects;

use App\Models\Partner;
use App\Models\Project;
use App\Models\Shared\Discussion;
use Livewire\Component;

class PartnerDiscuss extends Component
{
    public $project;

    public $partner;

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
        $this->partner = Partner::where('user_id', auth()->user()->id)->first();

        $projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.projects.partner-discuss', compact('projects'));
    }
}
