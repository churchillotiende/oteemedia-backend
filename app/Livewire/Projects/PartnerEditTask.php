<?php

namespace App\Livewire\Projects;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use Livewire\Component;

class PartnerEditTask extends Component
{
    public $name;

    public $description;

    public $project_id;

    public $user_id;

    public $status;

    public $start_date;

    public $end_date;

    public $priority;

    public $task;

    public $projects;

    public $employees;

    public $project_start_date;

    public $project_end_date;

    protected $rules = [
        'start_date' => 'required|after_or_equal:project_start_date|before_or_equal:project_end_date',
        'end_date' => 'required|after_or_equal:start_date|before_or_equal:project_end_date',
    ];

    public function mount($taskId, $projectId)
    {
        $this->task = Task::findorfail($taskId);
        $this->name = $this->task->name;
        $this->description = $this->task->description;
        // $this->project_id = Project::findorfail($projectId);
        $this->project_id = $projectId;
        $this->user_id = $this->task->user_id;
        $this->status = $this->task->status;
        $this->start_date = $this->task->start_date;
        $this->end_date = $this->task->end_date;
        $this->priority = $this->task->priority;

        $this->employees = Employee::orderBy('name')->get();

        $project = Project::findorfail($projectId);

        $this->project_start_date = $project->start_date;

        $this->project_end_date = $project->end_date;
    }

    public function submit()
    {
        $this->validate();

        if ($this->name) {
            $this->task->name = $this->name;
        }
        if ($this->description) {
            $this->task->description = $this->description;
        }
        if ($this->user_id) {
            $this->task->user_id = $this->user_id;
        }
        if ($this->status) {
            $this->task->status = $this->status;
        }
        if ($this->start_date) {
            $this->task->start_date = $this->start_date;
        }
        if ($this->end_date) {
            $this->task->end_date = $this->end_date;
        }
        if ($this->priority) {
            $this->task->priority = $this->priority;
        }
        $this->task->save();

        session()->flash('message.success', ' Task updated successfully');

        return redirect()->route('partner.task-list', $this->project_id);
    }

    public function render()
    {
        return view('livewire.projects.partner-edit-task');
    }
}
