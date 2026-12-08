<?php

namespace App\Livewire\Projects;

use App\Models\Donor;
use App\Models\Employee;
use App\Models\Partner;
use App\Models\Project;
use App\Models\ProjectDonor;
use App\Models\ProjectEmployee;
use App\Models\ProjectPartner;
use App\Models\ProjectThematicArea;
use App\Models\Shared\ThematicArea;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateProject extends Component
{
    public ?Collection $thematic_areas;

    public ?Collection $donors;

    public ?Collection $partners;

    public ?Collection $employees;

    public ?string $name;

    public ?string $status;

    public ?string $start_date;

    public ?string $end_date;

    public ?string $description;

    public ?string $priority;

    public ?array $selectedThematicArea = [];

    public ?array $selectedPartner = [];

    public ?array $selectedDonor = [];

    public ?array $selectedEmployee = [];

    public ?string $reference_no;

    protected $rules = [
        'start_date' => 'required',
        'end_date' => 'after_or_equal:start_date',
    ];

    public function mount()
    {
        $this->thematic_areas = ThematicArea::query()->orderBy('title')->get();
        $this->donors = Donor::query()->orderBy('name')->get();
        $this->partners = Partner::query()->orderBy('name')->get();
        $this->employees = Employee::query()->orderBy('name')->get();
        $this->description = '';
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $count = Project::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_no = 'PR'.$rno;

            $project = Project::create([
                'name' => $this->name,
                'status' => $this->status,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'description' => $this->description,
                'priority' => $this->priority,
                'reference_no' => $this->reference_no,
                'user_id' => auth()->user()->id,
            ]);

            foreach ($this->selectedPartner as $item) {
                $project_partner = new ProjectPartner;
                $project_partner->project_id = $project->id;
                $project_partner->partner_id = $item;
                $project_partner->save();
            }

            foreach ($this->selectedDonor as $item) {
                $project_donor = new ProjectDonor;
                $project_donor->project_id = $project->id;
                $project_donor->donor_id = $item;
                $project_donor->save();
            }

            foreach ($this->selectedThematicArea as $item) {
                $project_thematic_area = new ProjectThematicArea;
                $project_thematic_area->project_id = $project->id;
                $project_thematic_area->thematic_area_id = $item;
                $project_thematic_area->save();
            }

            foreach ($this->selectedEmployee as $item) {
                $project_employee = new ProjectEmployee;
                $project_employee->project_id = $project->id;
                $project_employee->employee_id = $item;
                $project_employee->save();
            }

            DB::commit();
        } catch (\Throwable $th) {
            \DB::rollBack();
            throw $th;
        }

        return redirect()->route('project.list')->with('message.success', 'Project saved successfully');
    }

    public function render()
    {
        return view('livewire.projects.create-project');
    }
}
