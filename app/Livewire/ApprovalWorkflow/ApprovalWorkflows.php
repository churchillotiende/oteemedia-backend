<?php

namespace App\Livewire\ApprovalWorkflow;

use App\Models\ApprovalWorkflow;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ApprovalWorkflows extends Component
{
    use WithPagination;

    public ?string $search;

    public $deleteId;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $approvalWorkflow = ApprovalWorkflow::findOrFail($this->deleteId);
        $approvalWorkflow->delete();

        return redirect()->route('approval-workflows.index')->with('message.success', 'Record has beeen deleted successfully');
    }

    public function render()
    {
        $approvalWorkflows = ApprovalWorkflow::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.approval-workflow.approval-workflows', compact('approvalWorkflows'));
    }
}
