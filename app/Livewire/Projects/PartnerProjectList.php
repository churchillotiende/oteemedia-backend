<?php

namespace App\Livewire\Projects;

use App\Models\Partner;
use App\Models\Project;
use Livewire\Component;

class PartnerProjectList extends Component
{
    public $partner;

    public function render()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.projects.partner-project-list', compact('projects'));
    }
}
