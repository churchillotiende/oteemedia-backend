<?php

namespace App\Livewire\Projects;

use App\Models\Partner;
use App\Models\Project;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class PartnerProjectDashboard extends Component
{
    use WithPagination;

    public $active_projects;

    public $completed_projects;

    public $open_tasks;

    public $inactive_projects;

    public $partner;

    public function mount()
    {
        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();
        $this->active_projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->where('status', 'Active')
            ->orderBy('name')
            ->count();
        $this->completed_projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->where('status', 'Completed')
            ->orderBy('name')
            ->count();
        $this->open_tasks = Task::query()
            ->where('user_id', $this->partner->id)
            ->where('status', 'Open')
            ->count();
        $this->inactive_projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->where('status', 'Inactive')
            ->orderBy('name')
            ->count();
        // dd($this->partners);
    }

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

        return view('livewire.projects.partner-project-dashboard', compact('projects'));
    }
}
