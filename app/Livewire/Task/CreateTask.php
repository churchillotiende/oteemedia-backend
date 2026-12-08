<?php

namespace App\Livewire\Task;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use Livewire\Component;

class CreateTask extends Component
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
            'user_id' => auth()->user()->id,
            // 'user_id' => 1,
            'status' => $this->status,
            'description' => $this->description,
            'start_date' => $this->start_date,
            'end_date' => ! empty($this->end_date) ? $this->end_date : null,
            'priority' => $this->priority,
        ]);

        session()->flash('message.success', ' Created Successfully.');

        return redirect()->route('project.tasks.list', $this->project_id);
    }

    public function render()
    {
        return view('livewire.task.create-task');
    }
}
