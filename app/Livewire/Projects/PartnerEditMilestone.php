<?php

namespace App\Livewire\Projects;

use App\Models\Milestone;
use App\Models\Partner;
use App\Models\Project;
use Livewire\Component;

class PartnerEditMilestone extends Component
{
    public $milestone;

    public $projects;

    public $name;

    public $description;

    public $project_id;

    public $project_name;

    public $user_id;

    public $start_date;

    public $end_date;

    public $project_start_date;

    public $project_end_date;

    public $partner;

    protected $rules = [
        'start_date' => 'required|after_or_equal:project_start_date|before_or_equal:project_end_date',
        'end_date' => 'required|after_or_equal:start_date|before_or_equal:project_end_date',
    ];

    public function mount($id, $projectId)
    {
        $this->milestone = Milestone::with('project')->findorfail($id);
        $this->name = $this->milestone->name;
        $this->description = $this->milestone->description;
        $this->project_id = $projectId;
        $this->project_name = $this->milestone->project->name;
        $this->user_id = $this->milestone->user_id;
        $this->start_date = $this->milestone->start_date;
        $this->end_date = $this->milestone->end_date;

        $loggedInUserId = auth()->user()->id;
        $this->partner = Partner::where('user_id', $loggedInUserId)->first();

        $this->projects = Project::with(['donors', 'partners', 'thematicAreas'])
            ->whereHas('partners', function ($query) {
                $query->where('partner_id', $this->partner->id);
            })
            ->orderBy('name')
            ->get();
    }

    public function submit()
    {
        $project = Project::findorfail($this->project_id);

        $this->project_start_date = $project->start_date;

        $this->project_end_date = $project->end_date;

        $this->validate();

        if ($this->name) {
            $this->milestone->name = $this->name;
        }
        if ($this->description) {
            $this->milestone->description = $this->description;
        }
        // if ($this->project_id) {
        //     $this->milestone->project_id = $this->project_id;
        // }
        if ($this->start_date) {
            $this->milestone->start_date = $this->start_date;
        }
        if ($this->end_date) {
            $this->milestone->end_date = $this->end_date;
        }

        $this->milestone->save();

        session()->flash('message.success', ' Milestone has been updated successfully');

        return redirect()->route('partner.milestone', $this->project_id);
    }

    public function render()
    {
        return view('livewire.projects.partner-edit-milestone');
    }
}
