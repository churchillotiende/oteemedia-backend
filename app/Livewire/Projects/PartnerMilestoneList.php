<?php

namespace App\Livewire\Projects;

use App\Models\Milestone;
use App\Models\Partner;
use App\Models\Project;
use Livewire\Component;

class PartnerMilestoneList extends Component
{
    public $milestones;

    public $deleteId;

    public $partner;

    public $projects;

    public $project_id;

    public function mount($id)
    {
        $this->project_id = $id;
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $this->projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();

        $projectIds = $this->projects->pluck('id');

        $this->milestones = Milestone::with('project')
            ->whereIn('project_id', $projectIds)
            ->orderBy('name')
            ->get();
        // dd($this->milestones);
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $milestone = Milestone::findorfail($this->deleteId);

        $milestone->delete();
        session()->flash('message.success', ' Milestone has been deleted successfully!');

        return redirect()->route('partner.milestone');
    }

    public function render()
    {
        return view('livewire.projects.partner-milestone-list');
    }
}
