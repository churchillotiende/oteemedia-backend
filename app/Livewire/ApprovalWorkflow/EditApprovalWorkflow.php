<?php

namespace App\Livewire\ApprovalWorkflow;

use App\Models\ApprovalWorkflow;
use App\Models\ApprovalWorkflowItem;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditApprovalWorkflow extends Component
{
    public ?ApprovalWorkflow $approvalWorkFlow;

    public $type;

    public $stages;

    public $notes;

    public $fields;

    public $employees;

    public $approvalStages = [];

    public function mount(?int $id = null): void
    {
        $this->approvalWorkFlow = $id ? ApprovalWorkflow::findOrFail($id) : new ApprovalWorkflow;
        $this->type = $this->approvalWorkFlow->type;
        $this->stages = $this->approvalWorkFlow->stages;
        $this->notes = $this->approvalWorkFlow->notes;

        // TODO::change this to employees
        // TODO::Remove user from list when selected
        // $this->employees = Employee::all();
        $this->employees = User::all();

        for ($i = 1; $i <= $this->stages; $i++) {
            $this->approvalStages[] = $i;
        }

        // $this->approvalStages = [];

        $new_field = [
            ['id' => null, 'approval_stage' => '', 'approver' => '', 'uuid' => strval(\Str::uuid())],
        ];

        $this->fields = count($this->approvalWorkFlow->items) > 0
            ? $this->approvalWorkFlow->items->map(fn (ApprovalWorkflowItem $item) => [
                'id' => $item->id,
                'approval_stage' => $item->approval_stage,
                'approver' => $item->approver,
                'uuid' => strval(\Str::uuid()),
            ])->toArray() : $new_field;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|string|unique:approval_workflows,type,'.$this->approvalWorkFlow->id,
            'stages' => 'required|integer',
            'fields' => 'required|array',
            'fields.*.approver' => 'required|integer',
            'fields.*.approval_stage' => 'required|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'This field is required',
            'type.unique' => 'This entry exists in the system. Consider editing.',
            'stages' => 'This field is required',
            'fields.*.approver.required' => 'The field item is required',
            'fields.*.approval_stage.required' => 'The field quantity is required',
        ];
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $this->approvalWorkFlow->type = $this->type;
            $this->approvalWorkFlow->stages = $this->stages;
            $this->approvalWorkFlow->notes = $this->notes;

            $this->approvalWorkFlow->save();
            $this->approvalWorkFlow->items()->delete();
            $this->approvalWorkFlow->items()->createMany($this->fields);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        return redirect()->route('approval-workflows.index')->with('message.success', 'Workflow has been saved successfully');
    }

    public function render()
    {
        return view('livewire.approval-workflow.edit-approval-workflow');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'approval_stage' => '', 'approver' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }

    public function updated($property)
    {
        if ($property == 'stages') {
            $this->approvalStages = [];
            for ($i = 1; $i <= $this->stages; $i++) {
                $this->approvalStages[] = $i;
            }
            // $this->approvalStages = $this->stages;
        }
    }
}
