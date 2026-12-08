<?php

namespace App\Livewire\Projects;

use App\Models\Task;
use Livewire\Component;

class TaskReport extends Component
{
    public $tasks;

    public function mount()
    {
        $this->tasks = Task::with('project')->get();
        // dd($this->tasks);
    }

    public function render()
    {
        return view('livewire.projects.task-report');
    }
}
