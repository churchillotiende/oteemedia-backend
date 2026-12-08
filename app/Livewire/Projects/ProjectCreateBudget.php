<?php

namespace App\Livewire\Projects;

use App\Models\Budget;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ProjectCreateBudget extends Component
{
    public $fields = [];

    public $reference_number;

    public $department_id;

    public $project_id;

    public $proposal_id;

    public $date;

    public $amount = 0;

    public $breakdown = 0;

    public $notes;

    public $done_by;

    public $status = 'pending';

    public $approved_by;

    public $rejected_by;

    public $projects = [];

    public $total_amount;

    // public function rules(): array
    // {
    //     return [
    //         'reference_number' => 'required|string',
    //         'department_id' => 'nullable|integer',
    //         'project_id' => 'nullable|integer',
    //         'proposal_id' => 'nullable|integer',
    //         'date' => 'nullable|date',
    //         'amount' => 'nullable|numeric',
    //         'notes' => 'nullable|string',
    //         'done_by' => 'nullable|string',
    //         'status' => 'nullable|string',
    //         'approved_by' => 'nullable|string',
    //         'rejected_by' => 'nullable|string',

    //         'fields' => 'nullable|array',
    //         'fields.*.item' => 'nullable|string',
    //         'fields.*.amount' => 'nullable|numeric',
    //     ];
    // }

    // public function messages(): array
    // {
    //     return [
    //         'requested_by' => 'This field is required',
    //         'date' => 'This field is required',
    //         'priority' => 'This field is required',
    //         'fields.*.item.required' => 'The field item is required',
    //         'fields.*.quantity.required' => 'The field quantity is required',
    //     ];
    // }
    public function mount()
    {
        $this->projects = Project::orderBy('name')->get();
        $this->fields = [
            ['id' => null, 'item' => '', 'amount' => 0, 'uuid' => strval(\Str::uuid())],
        ];
        // $this->amount = 0; // Initialize total amount to 0
        // $this->calculateTotalAmount();

    }

    public function submit()
    {
        // $this->validate();
        try {
            DB::beginTransaction();
            Log::info('Start saving budget');
            foreach ($this->fields as $k => $subArray) {
                $this->amount += $subArray['amount'] ?? 0;
            }
            Log::info('Start saving budget1');
            $count = Budget::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_number = 'BD0'.$rno;
            Log::info('Start saving budget2');
            $budget = Budget::create([
                'user_id' => auth()->user()->id,
                'reference_number' => $this->reference_number,
                'date' => $this->date,
                'project_id' => $this->project_id,
                'amount' => $this->amount,
                'notes' => $this->notes,
            ]);
            Log::info('Start saving budget3');
            $budget->items()->createMany($this->fields);
            Log::info('Start saving budget4');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }
        Log::info('Start saving budget5');

        return redirect()->route('project.budget')->with('message.success', 'Budget created successfully!');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'amount' => 0, 'uuid' => strval(\Str::uuid())];
        // $this->calculateTotalAmount();
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
        // $this->calculateTotalAmount();
    }

    public function render()
    {
        return view('livewire.projects.project-create-budget');
    }
}
