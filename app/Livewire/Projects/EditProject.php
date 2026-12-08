<?php

namespace App\Livewire\Projects;

use App\Models\Donor;
use App\Models\Employee;
use App\Models\Media;
use App\Models\Mediable;
use App\Models\Partner;
use App\Models\Project;
use App\Models\ProjectDonor;
use App\Models\ProjectPartner;
use App\Models\Projects\SubProject;
use App\Models\ProjectThematicArea;
use App\Models\Shared\ThematicArea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;
use Storage;
use Str;

class EditProject extends Component
{
    use WithFileUploads;

    public $donors;

    public $partners;

    public $thematic_areas;

    public $project;

    public $name;

    public $status;

    public $budget;

    public $start_date;

    public $end_date;

    public $description;

    public $priority;

    public $employee_id;

    public $donor_id = [];

    public $donor_name;

    public $employee_name;

    public $partner_id = [];

    public $partner_name;

    public $thematic_area_id = [];

    public $thematic_area_name;

    public $employees;

    public ?array $fields;

    public ?array $media;

    protected $rules = [
        'start_date' => 'required',
        'end_date' => 'after_or_equal:start_date',
        'fields.*.name' => 'required|string',
    ];

    public function message(): array
    {
        return [
            'fields.*.name.required' => 'This name field is required',
        ];
    }

    public function new_media(): array
    {
        return ['id' => null, 'current_path' => null, 'path' => null, 'name' => '', 'uuid' => strval(Str::uuid())];
    }

    public function mount($id)
    {
        $this->donors = Donor::orderBy('name')->get();
        $this->partners = Partner::orderBy('name')->get();
        $this->thematic_areas = ThematicArea::orderBy('title')->get();
        $this->employees = Employee::orderBy('name')->get();
        $this->project = Project::with('donors', 'partners', 'thematicAreas')->findorfail($id);
        // dd($this->project);
        $this->name = $this->project->name;
        $this->status = $this->project->status;
        // $this->budget = $this->project->budget;
        $this->start_date = $this->project->start_date;
        $this->end_date = $this->project->end_date;
        $this->description = $this->project->description;
        $this->priority = $this->project->priority;
        $this->employee_id = $this->project->employee_id;

        if (! $this->project->donors->isEmpty()) {
            $this->donor_id = $this->project->donors[0]->id;
            $this->donor_name = $this->project->donors[0]->name;
        } else {
            $this->donor_id = null;
            $this->donor_name = null;
        }
        if (! $this->project->employees->isEmpty()) {
            $this->employee_id = $this->project->employees[0]->id;
            $this->employee_name = $this->project->employees[0]->name;
        } else {
            $this->employee_id = null;
            $this->employee_name = null;
        }
        if (! $this->project->partners->isEmpty()) {
            $this->partner_id = $this->project->partners[0]->id;
            $this->partner_name = $this->project->partners[0]->name;
        } else {
            $this->partner_id = null; // or handle it as per your requirement
            $this->partner_name = null;
        }
        if (! $this->project->thematicAreas->isEmpty()) {
            $this->thematic_area_id = $this->project->thematicAreas[0]->id;
            $this->thematic_area_name = $this->project->thematicAreas[0]->title;
        } else {
            $this->thematic_area_id = null;
            $this->thematic_area_name = null;
        }

        $new_field = [['id' => null, 'name' => '', 'start_date' => '', 'end_date' => '', 'uuid' => strval(\Str::uuid())]];

        $this->fields =
            count($this->project->subProjects) > 0
                ? $this->project->subProjects
                    ->map(
                        fn (SubProject $subProject) => [
                            'id' => $subProject->id,
                            'name' => $subProject->name,
                            'start_date' => $subProject->start_date,
                            'end_date' => $subProject->end_date,
                            'uuid' => strval(\Str::uuid()),
                        ],
                    )
                    ->toArray()
                : $new_field;

        $this->media = count($this->project->mediables) > 0 ?
        $this->project->mediables->map(fn (Mediable $mediable) => [
            'id' => $mediable->id,
            'uuid' => strval(Str::uuid()),
            'name' => $mediable->media->name,
            'current_path' => $mediable->media->path,
            'path' => null,
        ])->toArray() : [$this->new_media()];
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            if ($this->name) {
                $this->project->name = $this->name;
            }
            if ($this->status) {
                $this->project->status = $this->status;
            }
            if ($this->start_date) {
                $this->project->start_date = $this->start_date;
            }
            if ($this->end_date) {
                $this->project->end_date = $this->end_date;
            }
            if ($this->description) {
                $this->project->description = $this->description;
            }
            if ($this->priority) {
                $this->project->priority = $this->priority;
            }
            if ($this->employee_id) {
                $this->project->employee_id = $this->employee_id;
            }
            if (is_array($this->donor_id) && count($this->donor_id) > 0) {
                $project_donor = ProjectDonor::where('project_id', $this->project->id)
                    ->where('donor_id', $this->project->donors[0]->id)
                    ->first();
                foreach ($this->donor_id as $item) {
                    $project_donor->donor_id = $item;
                    $project_donor->save();
                }
            }
            if (is_array($this->partner_id) && count($this->partner_id) > 0) {
                $project_partner = ProjectPartner::where('project_id', $this->project->id)
                    ->where('partner_id', $this->project->partners[0]->id)
                    ->first();
                foreach ($this->partner_id as $item) {
                    $project_partner->partner_id = $item;
                    $project_partner->save();
                }
            }
            if (is_array($this->thematic_area_id) && count($this->thematic_area_id) > 0) {
                $project_thematic_area = ProjectThematicArea::where('project_id', $this->project->id)
                    ->where('thematic_area_id', $this->project->thematicAreas[0]->id)
                    ->first();
                foreach ($this->thematic_area_id as $item) {
                    $project_thematic_area->thematic_area_id = $item;
                    $project_thematic_area->save();
                }
            }

            $this->project->save();

            // Update Sub-Projects
            foreach ($this->fields as $field) {
                if (! empty($field['name'])) {
                    $this->project->subProjects()->updateOrCreate(
                        ['id' => $field['id']],
                        [
                            'name' => $field['name'],
                            'start_date' => $field['start_date'] ?? '',
                            'end_date' => $field['end_date'] ?? '',
                        ],
                    );
                }
            }

            $added_media = [];
            foreach ($this->media as $field) {
                $old_path = $field['current_path'];
                /** @var Mediable $mediable */
                $mediable = $field['id'] ? Mediable::query()->findOrFail($field['id']) : new Mediable;

                $media = $mediable->media ?? new Media;
                $media->name = $field['name'];
                $media->path = $field['path']?->store('/public/media/files') ?? $old_path;
                $media->save();

                $mediable->media_id = $media->id;
                $mediable->mediable_id = $this->project->id;
                $mediable->mediable_type = Project::class;
                $mediable->save();

                if (! empty($old_path) && $media->path != $old_path) {
                    Storage::delete($old_path);
                }

                $added_media[] = $mediable->id;
            }

            Mediable::query()
                ->where('mediable_type', Project::class)
                ->where('mediable_id', $this->project->id)
                ->whereNotIn('id', $added_media)
                ->get()
                ->each->delete();

            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            Log::error('Error in updating project:'.$th);

            return;
        }

        session()->flash('message.success', ' updated successfully.');

        return redirect()->route('project.list');
    }

    public function render()
    {
        return view('livewire.projects.edit-project');
    }

    public function addField()
    {
        $this->fields[] = ['id' => null, 'name' => '', 'start_date' => '', 'end_date' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id)
    {
        array_splice($this->fields, $id, 1);
    }
}
