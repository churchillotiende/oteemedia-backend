<?php

namespace App\Livewire\Issues;

use App\Models\Employee;
use App\Models\Issue;
use App\Models\Project;
use Livewire\Component;

class EditIssue extends Component
{
    public $issue;

    public $projects;

    public $name;

    public $description;

    public $priority;

    public $due_date;

    public $project_id;

    public $project_name;

    public $user_id;

    public $status;

    public $employees;

    public function mount($id)
    {
        $this->issue = Issue::findorfail($id);
        $this->name = $this->issue->name;
        $this->description = $this->issue->description;
        $this->priority = $this->issue->priority;
        $this->due_date = $this->issue->due_date;
        $this->project_id = $this->issue->project_id;
        $this->project_name = $this->issue->project->name;
        $this->user_id = $this->issue->user_id;
        $this->status = $this->issue->status;

        $this->projects = Project::orderBy('name')->get();
        $this->employees = Employee::orderBy('name')->get();
    }

    public function submit()
    {
        // dd("Hit edit issue");
        if ($this->name) {
            $this->issue->name = $this->name;
        }
        if ($this->description) {
            $this->issue->description = $this->description;
        }
        if ($this->priority) {
            $this->issue->priority = $this->priority;
        }
        if ($this->due_date) {
            $this->issue->due_date = $this->due_date;
        }
        if ($this->project_id) {
            $this->issue->project_id = $this->project_id;
        }
        if ($this->user_id) {
            $this->issue->user_id = $this->user_id;
        }
        if ($this->status) {
            $this->issue->status = $this->status;
        }
        $this->issue->save();

        session()->flash('message.success', ' updated successfully');

        return redirect()->route('project.issues');
    }

    public function render()
    {
        return view('livewire.issues.edit-issue');
    }
}
