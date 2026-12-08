<?php

namespace App\Livewire\Milestone;

use App\Models\Employee;
use App\Models\Milestone;
use App\Models\Project;
use Livewire\Component;

class CreateMilestone extends Component
{
    public $projects;

    public $name;

    public $description;

    public $project_id;

    public $user_id;

    public $start_date;

    public $end_date;

    public $employees;

    public $project_start_date;

    public $project_end_date;

    protected $rules = [
        'start_date' => 'required|after_or_equal:project_start_date|before_or_equal:project_end_date',
        'end_date' => 'required|after_or_equal:start_date|before_or_equal:project_end_date',
    ];

    public function mount($id)
    {
        $this->project_id = $id;
        $this->employees = Employee::orderBy('name')->get();
        $this->projects = Project::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.milestone.create-milestone');
    }

    public function submit()
    {

        $project = Project::findorfail($this->project_id);

        $this->project_start_date = $project->start_date;

        $this->project_end_date = $project->end_date;

        $this->validate();

        Milestone::create([
            'name' => $this->name,
            'description' => $this->description,
            'project_id' => $this->project_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ]);

        session()->flash('message.success', ' Milestone created successfully');

        return redirect()->route('project.milestones', $this->project_id);
    }
}
