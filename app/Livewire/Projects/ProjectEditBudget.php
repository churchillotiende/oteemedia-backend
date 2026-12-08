<?php

namespace App\Livewire\Projects;

use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\Department;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ProjectEditBudget extends Component
{
    public $projects = [];

    public ?array $fields;

    public ?string $reference_number;

    public ?int $department_id;

    public ?int $project_id;

    public ?int $proposal_id;

    public ?string $date;

    public $amount = 0;

    public ?string $notes;

    public $done_by;

    public $status = 'pending';

    public $approved_by;

    public $rejected_by;

    public ?Budget $budget;

    public ?int $budgetId;

    public ?array $items;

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

    public function mount($id)
    {
        $this->projects = Project::orderBy('name')->get();

        $this->budget = Budget::findOrFail($id);
        $this->budgetId = $this->budget->$id;

        $this->reference_number = $this->budget->reference_number;
        $this->department_id = $this->budget->department_id;
        $this->project_id = $this->budget->project_id;
        $this->proposal_id = $this->budget->proposal_id;
        $this->date = $this->budget->date;
        $this->amount = $this->budget->amount;
        $this->notes = $this->budget->notes;
        // $this->done_by = $this->budget->done_by;
        // $this->status = $this->budget->status;
        // $this->approved_by = $this->budget->approved_by;
        // $this->rejected_by = $this->budget->rejected_by;
        // $this->fields = $this->budget->items;
        $new_field = [
            ['id' => null, 'item' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())],
        ];
        // $this->fields = count($this->budget->items) > 0
        //     ? $this->budget->items->map(fn (BudgetItem $item) => [
        //         'id' => $item->id,
        //         'item' => $item->item,
        //         'amount' => $item->amount,
        //         'uuid' => strval(\Str::uuid()),
        //     ])->toArray() : $new_field;
    }

    public function submit()
    {
        // $this->validate();
        try {
            DB::beginTransaction();
            $this->budget->update([
                'done_by' => auth()->user()->id,
                // 'reference_number' => $this->reference_number,
                'date' => $this->date,
                'department_id' => $this->department_id,
                'project_id' => $this->project_id,
                'proposal_id' => $this->proposal_id,
                'amount' => $this->amount,
                'notes' => $this->notes,
                'status' => $this->status,
            ]);

            $this->budget->items()->delete();
            $this->budget->items()->createMany($this->fields);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }

        return redirect()->route('budgets.index')->with('message.success', 'Budget updated successfully!');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }

    public function render()
    {
        return view('livewire.projects.project-edit-budget');
    }
}
