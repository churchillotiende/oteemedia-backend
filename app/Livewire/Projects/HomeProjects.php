<?php

namespace App\Livewire\Projects;

use App\Models\Project;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class HomeProjects extends Component
{
    use WithPagination;

    public $active_projects;

    public $completed_projects;

    public $open_tasks;

    public $inactive_projects;

    public function mount()
    {

        $this->active_projects = Project::where('status', 'Active')->count();
        $this->completed_projects = Project::where('status', 'Completed')->count();
        $this->open_tasks = Task::where('status', 'Closed')->count();
        $this->inactive_projects = Project::where('status', 'Inactive')->count();
        // dd($this->partners);
    }

    public function render()
    {
        $projects = Project::with('donors', 'partners', 'thematicAreas')->orderBy('name')->paginate(10);

        return view('livewire.projects.home-projects', compact('projects'));
    }
}
