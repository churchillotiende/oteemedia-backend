<?php

namespace App\Livewire\Milestone;

use App\Models\Milestone;
use App\Models\Project;
use Livewire\Component;

class EditMilestone extends Component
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

    protected $rules = [
        'start_date' => 'required|after_or_equal:project_start_date|before_or_equal:project_end_date',
        'end_date' => 'required|after_or_equal:start_date|before_or_equal:project_end_date',
    ];

    public function mount($id, $projectId)
    {
        $this->milestone = Milestone::with('project')->findorfail($id);
        $this->name = $this->milestone->name;
        $this->description = $this->milestone->description;
        // $this->project_id = $this->milestone->project_id;
        $this->project_name = $this->milestone->project->name;
        $this->user_id = $this->milestone->user_id;
        $this->start_date = $this->milestone->start_date;
        $this->end_date = $this->milestone->end_date;

        $this->projects = Project::orderBy('name')->get();
        $this->project_id = $projectId;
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

        return redirect()->route('project.milestones', $this->project_id);
    }

    public function render()
    {
        return view('livewire.milestone.edit-milestone');
    }
}
