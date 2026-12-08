<?php

namespace App\Livewire\Projects;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use Livewire\Component;

class PartnerCreateTask extends Component
{
    public $name;

    public $project_id;

    public $user_id;

    public $status;

    public $description;

    public $start_date;

    public $end_date;

    public $priority;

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

        $project = Project::findorfail($id);

        $this->project_start_date = $project->start_date;

        $this->project_end_date = $project->end_date;
    }

    public function submit()
    {
        $this->validate();

        Task::create([
            'name' => $this->name,
            'project_id' => $this->project_id,
            'user_id' => $this->user_id,
            // 'user_id' => 1,
            'status' => $this->status,
            'description' => $this->description,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'priority' => $this->priority,
        ]);

        session()->flash('message.success', ' Created Successfully.');

        return redirect()->route('partner.task-list', $this->project_id);
    }

    public function render()
    {
        return view('livewire.projects.partner-create-task');
    }
}
