<?php

namespace App\Livewire\Projects;

use App\Models\Project;
use App\Models\ProjectDonor;
use App\Models\ProjectPartner;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectList extends Component
{
    use WithPagination;

    public $thematic_areas;

    public $donors;

    public $partners;

    public $deleteId;

    public $loggedInemployee;

    public function mount()
    {
        $this->loggedInemployee = auth()->user()->employee;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        // dd($id);
        try {
            DB::beginTransaction();
            $project = Project::findorfail($this->deleteId);
            $project->delete();
            // $project_partners = ProjectPartner::where('project_id', $this->deleteId)->get();
            // foreach ($project_partners as $item) {
            //     $item->delete();
            // }
            // $project_donors = ProjectDonor::where('project_id', $this->deleteId)->get();
            // foreach ($project_donors as $item) {
            //     $item->delete();
            // }
            session()->flash('message.success', ' Project has been deleted successfully!');
            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
        }

        return redirect()->route('project.list');
    }

    public function render()
    {
        $employee = auth()->user()->employee;
        if (isset($employee)) {
            $loggedInEmployee = $employee->id;

            $projects = Project::with('donors', 'partners', 'thematicAreas', 'employees')
                ->whereHas('employees', function ($query) use ($loggedInEmployee) {
                    $query->where('employees.id', $loggedInEmployee);
                })
                ->orderBy('name')
                ->paginate(10);
        } else {
            $projects = Project::with('donors', 'partners', 'thematicAreas', 'employees')
                ->orderBy('name')
                ->paginate(10);
        }

        return view('livewire.projects.project-list', compact('projects'));
    }
}
